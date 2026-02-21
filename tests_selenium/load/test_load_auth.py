"""
Exercice 2 : Test de charge - Authentification de 10/100 utilisateurs en parallèle
"""
import sys
import os
import time
import csv
from datetime import datetime
from concurrent.futures import ThreadPoolExecutor, as_completed
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
from config import get_driver, BASE_URL, TEST_USERS


def save_results_to_csv(results, filename):
    """Enregistre les résultats dans un fichier CSV"""
    with open(filename, 'w', newline='', encoding='utf-8') as csvfile:
        fieldnames = ['user_id', 'email', 'start_time', 'end_time', 'duration_seconds', 'status', 'error_message']
        writer = csv.DictWriter(csvfile, fieldnames=fieldnames)
        
        writer.writeheader()
        for result in results:
            writer.writerow(result)
    
    print(f"\n✅ Résultats enregistrés dans: {filename}")


def test_login_single_user(user_id, email, password):
    """Test de connexion pour un seul utilisateur"""
    driver = None
    result = {
        'user_id': user_id,
        'email': email,
        'start_time': datetime.now().strftime('%Y-%m-%d %H:%M:%S.%f'),
        'end_time': None,
        'duration_seconds': None,
        'status': 'FAILED',
        'error_message': ''
    }
    
    start_time = time.time()
    
    try:
        driver = get_driver()
        driver.get(BASE_URL)
        
        # Remplir le formulaire
        email_field = WebDriverWait(driver, 10).until(
            EC.presence_of_element_located((By.ID, "email"))
        )
        password_field = driver.find_element(By.ID, "password")
        
        email_field.send_keys(email)
        password_field.send_keys(password)
        
        # Soumettre
        submit_button = driver.find_element(By.CSS_SELECTOR, "button[type='submit']")
        submit_button.click()
        
        # Vérifier la redirection
        WebDriverWait(driver, 10).until(
            EC.url_contains("/dashboard")
        )
        
        end_time = time.time()
        duration = end_time - start_time
        
        result['end_time'] = datetime.now().strftime('%Y-%m-%d %H:%M:%S.%f')
        result['duration_seconds'] = round(duration, 3)
        result['status'] = 'SUCCESS'
        
        print(f"✓ User {user_id} ({email}): {duration:.3f}s")
        
    except Exception as e:
        end_time = time.time()
        duration = end_time - start_time
        
        result['end_time'] = datetime.now().strftime('%Y-%m-%d %H:%M:%S.%f')
        result['duration_seconds'] = round(duration, 3)
        result['error_message'] = str(e)
        
        print(f"✗ User {user_id} ({email}): FAILED - {str(e)}")
        
    finally:
        if driver:
            driver.quit()
    
    return result


def test_load_parallel_users(num_users=10):
    """Test de charge avec plusieurs utilisateurs en parallèle"""
    print("=" * 80)
    print(f"TEST DE CHARGE: {num_users} utilisateurs en parallèle")
    print("=" * 80)
    
    test_accounts = []
    user_types = list(TEST_USERS.keys())
    
    for i in range(num_users):
        user_type = user_types[i % len(user_types)]
        user = TEST_USERS[user_type]
        test_accounts.append((i + 1, user["email"], user["password"]))
    
    print(f"\n📊 Lancement de {num_users} connexions simultanées...")
    print(f"⏱️  Début: {datetime.now().strftime('%Y-%m-%d %H:%M:%S')}\n")
    
    start_time = time.time()
    results = []
    
    max_workers = min(num_users, 20)
    
    with ThreadPoolExecutor(max_workers=max_workers) as executor:
        futures = [
            executor.submit(test_login_single_user, user_id, email, password)
            for user_id, email, password in test_accounts
        ]
        
        for future in as_completed(futures):
            results.append(future.result())
    
    end_time = time.time()
    total_duration = end_time - start_time
    
    successful = sum(1 for r in results if r['status'] == 'SUCCESS')
    failed = sum(1 for r in results if r['status'] == 'FAILED')
    avg_duration = sum(r['duration_seconds'] for r in results if r['duration_seconds']) / len(results)
    
    print("\n" + "=" * 80)
    print("📈 RÉSULTATS DU TEST DE CHARGE")
    print("=" * 80)
    print(f"Nombre total d'utilisateurs: {num_users}")
    print(f"Connexions réussies: {successful}")
    print(f"Connexions échouées: {failed}")
    print(f"Taux de réussite: {(successful/num_users)*100:.2f}%")
    print(f"Durée totale du test: {total_duration:.3f}s")
    print(f"Durée moyenne par connexion: {avg_duration:.3f}s")
    print("=" * 80)
    
    return results


if __name__ == "__main__":
    # Test avec 10 utilisateurs
    print("\n🔹 EXERCICE 2.1 & 2.2: Test avec 10 utilisateurs\n")
    results_10 = test_load_parallel_users(10)
    save_results_to_csv(results_10, 'load_test_10_users.csv')
    
    print("\n\n")
    time.sleep(5)
    
    # Test avec 100 utilisateurs
    print("\n🔹 EXERCICE 2.3: Test avec 100 utilisateurs\n")
    results_100 = test_load_parallel_users(100)
    save_results_to_csv(results_100, 'load_test_100_users.csv')
