import os
import shutil
import socket
import subprocess
import sys
import time
import urllib.request
import webbrowser

APP_NAME = "MealMate"
PHP_CANDIDATES = [
    r"C:\xampp\php\php.exe",
    r"C:\wamp64\bin\php\php.exe",
    r"C:\php\php.exe",
]


def find_php():
    php = shutil.which("php")
    if php:
        return php
    for path in PHP_CANDIDATES:
        if os.path.isfile(path):
            return path
    return None


def find_free_port(start=8000, end=8010):
    for port in range(start, end + 1):
        with socket.socket() as s:
            try:
                s.bind(("127.0.0.1", port))
                return port
            except OSError:
                continue
    return None


def app_source_dir():
    base = getattr(sys, "_MEIPASS", os.path.dirname(os.path.abspath(__file__)))
    bundled = os.path.join(base, "mealmate")
    if os.path.isdir(bundled):
        return bundled
    sibling = os.path.join(os.path.dirname(os.path.abspath(sys.argv[0])), "mealmate")
    if os.path.isdir(sibling):
        return sibling
    return None


def main():
    print("  MealMate - recipe sharing, meal planner, shopping list")
    print("  " + "-" * 52)

    src = app_source_dir()
    if not src:
        print("  ERROR: could not find the mealmate app files.")
        input("  Press Enter to exit...")
        return 1

    workdir = os.path.join(os.environ.get("LOCALAPPDATA", os.path.expanduser("~")), "MealMate")
    if os.path.isdir(workdir):
        shutil.rmtree(workdir, ignore_errors=True)
    shutil.copytree(src, workdir)

    php = find_php()
    if not php:
        print("  ERROR: PHP was not found on this machine.")
        print("  Install XAMPP (https://www.apachefriends.org) and try again.")
        input("  Press Enter to exit...")
        return 1

    port = find_free_port()
    if not port:
        print("  ERROR: no free port between 8000 and 8010.")
        input("  Press Enter to exit...")
        return 1

    server = subprocess.Popen(
        [php, "-S", f"127.0.0.1:{port}", "router.php"],
        cwd=workdir,
        stdout=subprocess.DEVNULL,
        stderr=subprocess.DEVNULL,
    )

    url = f"http://127.0.0.1:{port}/"
    for _ in range(40):
        try:
            urllib.request.urlopen(url, timeout=0.3)
            break
        except Exception:
            time.sleep(0.25)

    print(f"  Running at {url}")
    print("  Needs XAMPP MySQL up with the 'mealmate' database imported.")
    print("  Close this window to stop the server.")
    webbrowser.open(url)

    try:
        server.wait()
    except KeyboardInterrupt:
        server.terminate()
    return 0


if __name__ == "__main__":
    sys.exit(main())
