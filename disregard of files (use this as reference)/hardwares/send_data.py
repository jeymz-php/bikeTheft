import serial
import requests
import time

# Connect to your Arduino's Serial Port
arduino = serial.Serial('COM5', 9600)  # Change COM6 to your port

# Your PHP website URL
url = "http://192.168.12.97/newbiketheft/bikeTheft/receive_data.php"

while True:
    if arduino.in_waiting > 0:
        try:
            # Read the incoming data from Arduino (without garbage)
            motor_status = arduino.readline().decode('utf-8', errors='ignore').strip()
            
            # Ignore empty data or invalid bytes
            if motor_status == "":
                continue
            
            # Send the motor status to the PHP website
            response = requests.get(url + "?motor_status=" + motor_status)
            print("Motor Status: " + motor_status)
            print("Response: " + response.text)
            
        except UnicodeDecodeError:
            print("Ignoring invalid data...")
            
    time.sleep(1)