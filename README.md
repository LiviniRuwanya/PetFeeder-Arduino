## IoT-based Pet Feeder

A complete project to dispense food with a servo motor, monitor food and water levels via ultrasonic sensors, control a water pump through a relay, and configure schedules/thresholds using a PHP/MySQL web app.

### Features
- Web UI to set water level thresholds, define multiple feeding times, and toggle pump status
- User auth with registration and login (hashed passwords)
- JSON APIs for device integration:
  - GET `api/get_settings.php`
  - POST `api/set_pump.php`
  - POST `api/report_status.php`
- Arduino sketch `TCC_project.ino` using DS3231 RTC, ultrasonic sensors, servo, and relay

### Project Structure
```
IOT-based-pet-feeder/
  IOT-based-pet-feeder/
    api/
      get_settings.php
      report_status.php
      set_pump.php
    config.php
    index.php
    login.php
    register.php
    schema.sql
    TCC_project.ino
```

### Prerequisites
- PHP 7.4+ or 8.x with mysqli
- MySQL/MariaDB
- Web server (PHP built-in, XAMPP/WAMP, or similar)
- Arduino IDE
- Hardware:
  - Arduino UNO (for offline demo) or ESP8266/ESP32 (for Wi‑Fi)
  - DS3231 RTC
  - 3x HC-SR04 ultrasonic sensors
  - Servo (e.g., SG90)
  - Relay module + pump

### 1) Database Setup
1. Create database (name defaults to `dunalpj` in `config.php`).
   ```bash
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS dunalpj CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```
2. Import schema:
   ```bash
   mysql -u root -p dunalpj < IOT-based-pet-feeder/schema.sql
   ```

### 2) Configure Server
1. Edit `IOT-based-pet-feeder/config.php` with your DB credentials.
2. Start a server (from the outer project root):
   ```powershell
   php -S localhost:8000 -t IOT-based-pet-feeder
   ```
   Then open `http://localhost:8000/`.

### 3) Register and Login
1. Go to `http://localhost:8000/register.php` and create a user.
2. Login at `http://localhost:8000/login.php`.
3. You’ll be redirected to `index.php` (session-protected).

### 4) Web UI Usage
- Set top/bottom water levels and add one or more feeding times.
- Click Update Settings to save.
- Use Pump Control to manually set pump On/Off.
- The form preloads existing values from the database.

### 5) API Reference (JSON)
- GET `api/get_settings.php`
  - Response example:
    ```json
    {
      "success": true,
      "data": {
        "pump": {"id":1,"top_level":0,"bottom_level":0,"status":0},
        "feeding_times": ["08:00:00","20:00:00"]
      },
      "error": null
    }
    ```
- POST `api/set_pump.php`
  - Body: `{ "status": 0|1 }`
  - Example:
    ```powershell
    curl.exe -X POST -H "Content-Type: application/json" -d "{\"status\":1}" http://localhost:8000/api/set_pump.php
    ```
- POST `api/report_status.php`
  - Body: `{ "food_level": int, "water_level": int, "outside_level": int }`
  - Example:
    ```powershell
    curl.exe -X POST -H "Content-Type: application/json" -d "{\"food_level\":12,\"water_level\":9,\"outside_level\":15}" http://localhost:8000/api/report_status.php
    ```

### 6) Hardware and Sketch Notes
- Libraries: Servo, NewPing, RTClib (Adafruit)
- Pins in `TCC_project.ino`:
  - Servo `motorPin` = A0 (use a PWM digital pin if needed)
  - Food: trig 7, echo 6
  - Water (bowl): trig 4, echo 3
  - Outside (tank): trig 8, echo 9
  - Relay (pump): D13
  - DS3231 on I2C (SDA/SCL)
- Behavior:
  - Reads RTC, prints time
  - Measures food/water levels
  - Feeds at fixed `feedHour`/`feedMinute`
  - Turns on pump if outside level threshold is exceeded

#### Moving to server-driven control (ESP8266/ESP32)
1. Connect Wi‑Fi.
2. `GET /api/get_settings.php` for thresholds/schedule/pump status.
3. Apply pump state; feed at returned times.
4. `POST /api/report_status.php` with sensor readings.

### 7) Calibration
- Adjust ultrasonic distance math to match your containers.
- Tune servo angles/time to dispense correct portion.
- Adjust pump on-time to fit your pump flow.

### 8) Security
- Change DB credentials; avoid `root` with blank password.
- Prefer HTTPS and secure session settings if exposed beyond LAN.
- Consider CSRF for forms and tokens for device API calls.

### 9) Troubleshooting
- DB errors: verify credentials and `mysqli` extension.
- Session/login issues: ensure session storage is writable.
- API 500s: check server error logs.
- No servo movement: verify power; try a PWM digital pin.
- RTC incorrect: device will set time from compile time if power lost; re-upload.

### demo video link :- https://drive.google.com/file/d/1K9u5jfPE1Q90CrxAHAsp3FyuAFJD1R6G/view?usp=sharing

