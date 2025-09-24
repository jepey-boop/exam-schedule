import os
from flask import Flask, render_template, request, redirect, url_for, session, send_from_directory, abort
import pymysql
from pymysql.cursors import DictCursor
from dotenv import load_dotenv

load_dotenv()

app = Flask(__name__)
app.secret_key = os.environ.get("FLASK_SECRET_KEY", "dev-secret-key-change-me")

DB_HOST = os.environ.get("DB_HOST", "localhost")
DB_USER = os.environ.get("DB_USER", "root")
DB_PASS = os.environ.get("DB_PASS", "")
DB_NAME = os.environ.get("DB_NAME", "exam_scheduler")

SCHEMA_READY = False

def _run_sql_script_without_db(sql_text: str) -> None:
    conn = pymysql.connect(host=DB_HOST, user=DB_USER, password=DB_PASS, cursorclass=pymysql.cursors.Cursor, autocommit=True)
    try:
        with conn.cursor() as cur:
            for stmt in [s.strip() for s in sql_text.split(';') if s.strip()]:
                cur.execute(stmt)
    finally:
        conn.close()


def get_db_connection():
    try:
        conn = pymysql.connect(
            host=DB_HOST,
            user=DB_USER,
            password=DB_PASS,
            database=DB_NAME,
            cursorclass=DictCursor,
            autocommit=True,
        )
    except pymysql.err.OperationalError as e:
        if getattr(e, 'args', [None])[0] == 1049:
            sql_path = os.path.join(os.path.dirname(__file__), 'db_init.sql')
            if os.path.exists(sql_path):
                with open(sql_path, 'r', encoding='utf-8') as f:
                    sql_text = f.read()
                _run_sql_script_without_db(sql_text)
                conn = pymysql.connect(
                    host=DB_HOST,
                    user=DB_USER,
                    password=DB_PASS,
                    database=DB_NAME,
                    cursorclass=DictCursor,
                    autocommit=True,
                )
            else:
                raise
        else:
            raise
    global SCHEMA_READY
    if not SCHEMA_READY:
        try:
            with conn.cursor() as cur:
                cur.execute(
                    "SELECT COUNT(*) AS c FROM information_schema.columns WHERE table_schema=%s AND table_name='users' AND column_name='full_name'",
                    (DB_NAME,),
                )
                row = cur.fetchone() or {"c": 0}
                if int(row.get("c", 0)) == 0:
                    cur.execute("ALTER TABLE users ADD COLUMN full_name VARCHAR(255) NULL")
        except Exception:
            pass
        SCHEMA_READY = True
    return conn


@app.route("/mmaci logo.png")
def serve_logo():
    # Serve logo from project root to avoid moving the existing file
    root_dir = os.path.dirname(os.path.abspath(__file__))
    return send_from_directory(root_dir, "mmaci logo.png")


@app.route("/", methods=["GET", "POST"])
@app.route("/login", methods=["GET", "POST"]) 
def login():
    error = None
    if request.method == "POST":
        username = request.form.get("username")
        password = request.form.get("password")
        with get_db_connection() as conn:
            with conn.cursor() as cur:
                cur.execute(
                    "SELECT * FROM users WHERE username=%s AND password=%s",
                    (username, password),
                )
                user = cur.fetchone()
        if user:
            session["user"] = user
            if user.get("role") == "admin":
                return redirect(url_for("dashboard"))
            else:
                return redirect(url_for("dashboard"))
        else:
            error = "Invalid username or password!"
    return render_template("login.html", error=error)


@app.route("/logout")
def logout():
    session.clear()
    return redirect(url_for("login"))


def require_login():
    if "user" not in session:
        return False
    return True


def is_admin():
    return bool(session.get("user") and session["user"].get("role") == "admin")


@app.route("/dashboard")
def dashboard():
    if not require_login():
        return redirect(url_for("login"))
    admin = is_admin()
    dept_param = request.args.get("dept")
    sec_param = request.args.get("sec")

    with get_db_connection() as conn:
        with conn.cursor() as cur:
            cur.execute("SELECT * FROM department")
            departments = cur.fetchall()

            dept = None
            sections = []
            schedule_by_type = {}
            exam_types = ["Prelim", "Midterm", "Pre-Final", "Final"]

            if dept_param:
                cur.execute("SELECT * FROM department WHERE id=%s", (dept_param,))
                dept = cur.fetchone()
                cur.execute(
                    "SELECT * FROM section WHERE department_id=%s",
                    (dept_param,),
                )
                sections = cur.fetchall()

            if sec_param:
                for exam_type in exam_types:
                    cur.execute(
                        "SELECT * FROM schedule WHERE section_id=%s AND exam_type=%s",
                        (sec_param, exam_type),
                    )
                    schedule_by_type[exam_type] = cur.fetchall()

    return render_template(
        "dashboard.html",
        is_admin=admin,
        departments=departments,
        selected_dept=dept,
        sections=sections,
        selected_sec=sec_param,
        exam_types=["Prelim", "Midterm", "Pre-Final", "Final"],
        schedule_by_type=schedule_by_type,
    )


@app.route("/add_department", methods=["POST"]) 
def add_department():
    if not is_admin():
        abort(403)
    name = request.form.get("dept_name")
    if name:
        with get_db_connection() as conn:
            with conn.cursor() as cur:
                cur.execute("INSERT INTO department (name) VALUES (%s)", (name,))
    return redirect(url_for("dashboard"))


@app.route("/add_section", methods=["POST"]) 
def add_section():
    if not is_admin():
        abort(403)
    dept_id = request.form.get("department_id")
    year_level = request.form.get("year_level")
    section_name = request.form.get("section_name")
    if dept_id and year_level and section_name:
        with get_db_connection() as conn:
            with conn.cursor() as cur:
                cur.execute(
                    "INSERT INTO section (year_level, section_name, department_id) VALUES (%s,%s,%s)",
                    (year_level, section_name, int(dept_id)),
                )
    return redirect(url_for("dashboard", dept=dept_id))


@app.route("/add_schedule", methods=["POST"]) 
def add_schedule():
    if not is_admin():
        abort(403)
    section_id = request.form.get("section_id")
    exam_type = request.form.get("exam_type")
    subject = request.form.get("subject")
    exam_date = request.form.get("exam_date")
    exam_time = request.form.get("exam_time")
    room = request.form.get("room")
    if section_id and exam_type and subject and exam_date and exam_time and room:
        with get_db_connection() as conn:
            with conn.cursor() as cur:
                cur.execute(
                    "INSERT INTO schedule (section_id, exam_type, subject, exam_date, exam_time, room) VALUES (%s,%s,%s,%s,%s,%s)",
                    (section_id, exam_type, subject, exam_date, exam_time, room),
                )
    return redirect(url_for("dashboard", sec=section_id))


@app.route("/delete_department")
def delete_department():
    if not is_admin():
        abort(403)
    id_param = request.args.get("id")
    if id_param:
        with get_db_connection() as conn:
            with conn.cursor() as cur:
                cur.execute("DELETE FROM department WHERE id=%s", (id_param,))
    return redirect(url_for("dashboard"))


@app.route("/delete_schedule")
def delete_schedule():
    if not is_admin():
        abort(403)
    id_param = request.args.get("id")
    sec = request.args.get("sec")
    if id_param:
        with get_db_connection() as conn:
            with conn.cursor() as cur:
                cur.execute("DELETE FROM schedule WHERE id=%s", (id_param,))
    return redirect(url_for("dashboard", sec=sec))


@app.route("/delete_section")
def delete_section():
    if not is_admin():
        abort(403)
    id_param = request.args.get("id")
    dept = request.args.get("dept")
    if id_param:
        with get_db_connection() as conn:
            with conn.cursor() as cur:
                cur.execute("DELETE FROM section WHERE id=%s", (id_param,))
    if dept:
        return redirect(url_for("dashboard", dept=dept))
    return redirect(url_for("dashboard"))


@app.route("/student_login", methods=["GET", "POST"]) 
def student_login():
    error = None
    if request.method == "POST":
        school_id = request.form.get("school_id")
        if not school_id:
            error = "School ID is required."
        else:
            with get_db_connection() as conn:
                with conn.cursor() as cur:
                    cur.execute(
                        "SELECT * FROM users WHERE username=%s AND role='student'",
                        (school_id,),
                    )
                    user = cur.fetchone()
            if user:
                session["user"] = user
                return redirect(url_for("dashboard"))
            else:
                error = "Student not found. Please check your School ID."
    return render_template("student_login.html", error=error)


@app.route("/students")
def manage_students():
    if not is_admin():
        abort(403)
    with get_db_connection() as conn:
        with conn.cursor() as cur:
            cur.execute("SELECT id, username, full_name FROM users WHERE role='student' ORDER BY id DESC")
            students = cur.fetchall()
    return render_template("students.html", students=students)


@app.route("/add_student", methods=["POST"]) 
def add_student():
    if not is_admin():
        abort(403)
    school_id = request.form.get("school_id")
    full_name = request.form.get("full_name")
    if school_id and full_name:
        with get_db_connection() as conn:
            with conn.cursor() as cur:
                cur.execute(
                    "INSERT IGNORE INTO users (username, full_name, password, role) VALUES (%s, %s, %s, 'student')",
                    (school_id, full_name, ''),
                )
    return redirect(url_for("manage_students"))


@app.route("/delete_student")
def delete_student():
    if not is_admin():
        abort(403)
    id_param = request.args.get("id")
    if id_param:
        with get_db_connection() as conn:
            with conn.cursor() as cur:
                cur.execute("DELETE FROM users WHERE id=%s AND role='student'", (id_param,))
    return redirect(url_for("manage_students"))


@app.template_filter("selected")
def selected(value, expected):
    return "selected" if str(value) == str(expected) else ""


if __name__ == "__main__":
    app.run(host="0.0.0.0", port=5000, debug=True)
