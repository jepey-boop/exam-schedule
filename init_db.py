import os
import pymysql

def run_sql_script(sql_text: str):
    host = os.environ.get("DB_HOST", "localhost")
    user = os.environ.get("DB_USER", "root")
    password = os.environ.get("DB_PASS", "")
    conn = pymysql.connect(host=host, user=user, password=password, cursorclass=pymysql.cursors.Cursor, autocommit=True)
    try:
        with conn.cursor() as cur:
            for stmt in [s.strip() for s in sql_text.split(';') if s.strip()]:
                cur.execute(stmt)
    finally:
        conn.close()

if __name__ == "__main__":
    sql_path = os.path.join(os.path.dirname(__file__), 'db_init.sql')
    with open(sql_path, 'r', encoding='utf-8') as f:
        sql_text = f.read()
    run_sql_script(sql_text)
    print("Database initialized.")
