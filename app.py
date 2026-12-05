import os
import psycopg2
import psycopg2.extras
from dotenv import load_dotenv
from flask import Flask, render_template

load_dotenv()

app = Flask(__name__)
app.secret_key = os.environ["SECRET_KEY"]


def get_db():
    return psycopg2.connect(os.environ["DATABASE_URL"])


@app.route("/")
def index():
    conn = get_db()
    try:
        with conn.cursor(cursor_factory=psycopg2.extras.RealDictCursor) as cur:
            cur.execute(
                "SELECT id, title, description, duration_min "
                "FROM movies ORDER BY title"
            )
            movies = cur.fetchall()
    finally:
        conn.close()
    return render_template("index.html", movies=movies)


if __name__ == "__main__":
    app.run(debug=True)