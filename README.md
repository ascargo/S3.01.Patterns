# S3.01.Patterns

This repository contains solutions to selected **design pattern exercises** in PHP.  
It currently covers:

1. **Singleton Pattern** — modeled with _Tigger_ from _Winnie the Pooh_.
2. **Dependency Injection** — modeled with the everyday scenario of leaving home with wallet, keys, and phone.

# 🐯 Tigger Singleton Exercise

This exercise is part of the **Design Patterns in PHP** practice set.  
It demonstrates the **Singleton Pattern** using the famous character **Tigger** from _Winnie the Pooh_.

---

## 🎯 Goal

- Ensure that **only one instance of Tigger** can ever exist.
- Provide a method `roar()` that prints `"Grrr!"` and increments a counter.
- Provide a method `getCounter()` that returns how many times Tigger has roared.
- Protect against creating extra instances using:
  - `new` (private constructor)
  - `clone` (custom `__clone`)
  - `unserialize` (custom `__wakeup`)

---

## 📂 Files

- `Tigger.php` → Contains the `Tigger` class implemented as a Singleton.
- `demo.php` → Example script that uses `Tigger` to demonstrate the pattern.

---

## 📝 How it works

1. The constructor is **private**, so you cannot create a Tigger using `new Tigger()`.
2. Instead, you call `Tigger::getInstance()`:
   - If no Tigger exists yet, it builds one.
   - If one already exists, it returns the same instance.
3. Every time you call `roar()`, it prints `"Grrr!"` and increments an internal counter.
4. `getCounter()` lets you see how many times Tigger has roared.
5. Attempts to `clone` or `unserialize` a Tigger will throw exceptions.

---

## ▶️ Running the demo

From your browser: http://localhost/cursoPHP/S3.01.Patterns/demo.php

✅ Expected Output
Building character...
Grrr!
Grrr!
Counter: 2
Grrr!
Counter: 3
Same instance? Yes
Clone test: Naughty, naughty! You cannot clone the One and Only Tigger.
Unserialize test: Really?! That’s a dirty trick! You cannot unserialize this singleton.

🚪 Dependency Injection Exercise

This exercise is part of the Design Patterns in PHP practice set.
It demonstrates the Dependency Injection Pattern using the everyday scenario of preparing to leave home.

🎯 Goal

Model a Human class that needs:

Wallet

House keys

One form of transport (Car keys, Motorbike keys, or Transport card)

Smartphone

Use Dependency Injection so the Human receives these items from the outside, rather than creating them internally.

Add a method leaveHome() that prints the items being carried.

📂 Files

Wallet.php, HouseKeys.php, CarKeys.php, MotorbikeKeys.php, TransportCard.php, Smartphone.php → simple item classes.

Human.php → class that accepts dependencies in its constructor.

index.php → example script that shows different humans leaving home with different item combinations.

📝 How it works

Each item (wallet, keys, transport, phone) is a separate class with a name() method.

The Human class accepts these objects in its constructor.

This way, we can “inject” different dependencies without changing the Human class.

The leaveHome() method prints a summary of what the human is carrying.

Adding new options (e.g., MotorbikeKeys) doesn’t require changing Human.php, only creating a new class.

▶️ Running the demo

From your browser:

http://localhost/cursoPHP/S3.01.Patterns/dependencyInjection/index.php

From the terminal:

php dependencyInjection/index.php

✅ Expected Output
Leaving home with: wallet, house keys, car keys, smartphone
Leaving home with: wallet, house keys, motorbike keys, smartphone
Leaving home with: wallet, house keys, transport card, smartphone
Leaving home with: wallet, house keys, transport card, smartphone
