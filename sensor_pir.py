import RPi.GPIO as GPIO
import time
from gpiozero import AngularServo
import requests


# Konfigurasi Pin
pir_pin = 17      # Pin untuk sensor PIR
servo_pin = 27    # Pin untuk servo
buzzer_pin = 22   # Pin untuk buzzer


# URL API
url = "http://192.168.1.226/api/add.php"  # Ganti dengan IP laptop Anda


# Inisialisasi GPIO
GPIO.setmode(GPIO.BCM)
GPIO.setup(pir_pin, GPIO.IN)
GPIO.setup(buzzer_pin, GPIO.OUT)


# Inisialisasi Servo
servo = AngularServo(servo_pin, min_angle=0, max_angle=180)
servo.angle = None  # Matikan servo (tidak ada sinyal PWM)


def servo_move():
    """
    Fungsi untuk menggerakkan servo bolak-balik antara 0 dan 180 derajat.
    """
    try:
        # Gerakkan ke 180 derajat
        servo.angle = 180
        time.sleep(1)


        # Gerakkan ke 0 derajat
        servo.angle = 0
        time.sleep(1)
    except Exception as e:
        print(f"Kesalahan pada servo: {e}")


def send_data_to_api(message):
    """
    Fungsi untuk mengirim data ke API.
    """
    payload = {"pir": message}
    try:
        response = requests.get(url, params=payload)
        if response.status_code == 200:
            print("Data berhasil dikirim ke API.")
        else:
            print(f"Terjadi kesalahan saat mengirim data: {response.status_code}")
    except requests.exceptions.RequestException as e:
        print(f"Kesalahan saat mengirim request ke API: {e}")
def main():
    print("Sistem siap...")
    try:
        while True:
            pir_state = GPIO.input(pir_pin)


            if pir_state == GPIO.HIGH:
                print("Ada pergerakan!")
                send_data_to_api(1)


                # Nyalakan buzzer
                GPIO.output(buzzer_pin, GPIO.HIGH)


                # Gerakkan servo bolak-balik
                servo_move()
            else:
                print("Tidak ada pergerakan.")
                send_data_to_api(0)


                # Matikan buzzer
                GPIO.output(buzzer_pin, GPIO.LOW)


                # Servo mati (tidak ada sinyal)
                servo.angle = None


            # Delay kecil untuk pembacaan stabil
            time.sleep(0.5)


    except KeyboardInterrupt:
        print("Program dihentikan oleh pengguna.")


    finally:
        GPIO.cleanup()  # Membersihkan pin GPIO setelah selesai


if __name__ == "__main__":
    main()
