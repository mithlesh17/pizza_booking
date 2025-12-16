import requests
import sys
import random
import string
import time

BASE_URL = "http://localhost:8091"

def get_random_string(length=10):
    return ''.join(random.choices(string.ascii_lowercase, k=length))

def run_test():
    session = requests.Session()
    
    # 1. Register
    email = f"test_{get_random_string()}@example.com"
    password = "password123"
    print(f"Registering user: {email}")
    
    try:
        r = session.post(f"{BASE_URL}/register.php", data={
            "email": email,
            "password": password
        }, allow_redirects=False)
        
        # Expect redirect to / on success (or auto login)
        if r.status_code != 302:
            print(f"FAILED: Registration did not redirect. Status: {r.status_code}")
            # print(r.text) 
            return False
            
        print("Registration successful (redirected).")
        
        # 2. Login (Usually registration logs you in, but let's verify login explicitly if needed. 
        # based on register.php logic, it sets session immediately. So we are logged in.)
        
        # Verify we are logged in by checking if we can access a protected page or see "Logout"
        r = session.get(f"{BASE_URL}/index.php")
        if "Logout" not in r.text and "Login" in r.text:
             # Try explicit login if not logged in
            print("Not logged in after registration? Trying explicit login.")
            r = session.post(f"{BASE_URL}/login.php", data={
                "email": email,
                "password": password
            }, allow_redirects=False)
            if r.status_code != 302:
                 print(f"FAILED: Login did not redirect. Status: {r.status_code}")
                 return False

        # Place an order via index.php
        print("Placing an order...")
        r = session.post(f"{BASE_URL}/index.php", data={
            'pizza': 'Pepperoni',
            'size': 'Medium',
            'quantity': 2,
            'customer_name': 'Test User',
            'address': '123 Test St',
            'phone': '1234567890'
        })

        if r.status_code != 200:
            print(f"FAILED: Order placement failed. Status: {r.status_code}")
            return False
            
        if "Order placed successfully" not in r.text and "My Orders" not in r.text:
            # index.php might just show the success message in the HTML
            # We look for the success message explicitly variable we set: "Order placed successfully!"
            pass 
        
        # Verify order appears in My Orders
        print("Verifying order in My Orders...")
        r = session.get(f"{BASE_URL}/my_orders.php")
        if "Pepperoni" not in r.text:
            print("FAILED: Did not find 'Pepperoni' in my_orders.php")
            return False
        
        print("Test Passed!")
        return True

    except Exception as e:
        print(f"EXCEPTION: {e}")
        return False

if __name__ == "__main__":
    # Wait a bit for server to be ready if invoked immediately after start
    # time.sleep(2) 
    if run_test():
        sys.exit(0)
    else:
        sys.exit(1)
