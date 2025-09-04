#include <Servo.h>
#include <NewPing.h>
#include <Wire.h>
#include <RTClib.h>


Servo motor;
RTC_DS3231 rtc;


// Define pins
const int motorPin = A0;
const int trigPinOutWater = 8;
const int echoPinOutWater = 9;
const int trigPinFood = 7;
const int echoPinFood = 6;
const int trigPinWater = 4;
const int echoPinWater = 3;
const int relayPin = 13;


// Define ultrasonic sensors
NewPing sonarOutWater(trigPinOutWater, echoPinOutWater, 40);
NewPing sonarFood(trigPinFood, echoPinFood, 100);
NewPing sonarWater(trigPinWater, echoPinWater,30);


// Set Feeding time
const int feedHour = 22;
const int feedMinute = 40;

bool hasFed = false;


void setup() {
  Serial.begin(9600);
  
  if (!rtc.begin()) {
    Serial.println("Couldn't find RTC");
    while (1);
  }
  // set the time
  if (rtc.lostPower()) {
    Serial.println("RTC lost power, let's set the time!");
    rtc.adjust(DateTime(F(__DATE__), F(__TIME__)));
  }
  // defind motor port
  motor.attach(motorPin);
  motor.write(10);

  // Initialize relay
  pinMode(relayPin, OUTPUT);
  digitalWrite(relayPin, LOW);
}

void loop() {
  DateTime now = rtc.now();

  Serial.print(now.hour(), DEC);
  Serial.print(':');
  Serial.print(now.minute(), DEC);
  Serial.print(':');
  Serial.print(now.second(), DEC);
  Serial.println();

  // print food level
  int foodLevel = checkFoodLevel();
  Serial.print("Food level ");
  Serial.println(foodLevel);

  // print water level
  int waterLevel = checkWaterLevel();
  Serial.print("water level ");
  Serial.println(waterLevel);

  // print water level outside
  int waterLevelo = checkWaterLevelOutside();
  Serial.print("water level outside ");
  Serial.println(waterLevelo);

  // Feeding time check
  if (now.hour() == feedHour && now.minute() == feedMinute && !hasFed) {
    // Check food level 
    if (foodLevel <0) {  
      Serial.println("Food level low, cannot feed");
      
    } else {
      feedPet();
      hasFed = true;
    }
  }
  if (now.minute() != feedMinute) {
    hasFed = false;
  }
  // Activate water pump if water level is low
  int waterLevelOutside = checkWaterLevelOutside();
  if (waterLevelOutside > 11) {  
    Serial.println("Water level low, activating pump");
    digitalWrite(relayPin, HIGH);  // Turn on pump
    delay(13000);  
    digitalWrite(relayPin, LOW); 
  }
  
  delay(1000);

}
void feedPet() {
  Serial.println("Feeding time!");

  // Rotate servo to dispense food
  motor.write(100);  
  delay(3000); 
  motor.write(10);
}

int checkWaterLevelOutside() {
  // Measure distance for water level out side
  int distance = sonarOutWater.ping_cm();
  return distance;
}

int checkFoodLevel() {
  // Measure distance for food level
  int distance = 30-sonarFood.ping_cm();
  return distance;
}
int checkWaterLevel() {
  // Measure distance for water level
  int distance = 17-sonarWater.ping_cm();
  return distance;
}