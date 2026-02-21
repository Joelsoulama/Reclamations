"""
Exercice 3 : Test de performance - Mesure des temps de réponse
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


def save_performance_results_to_csv(results, filename):
    """Enregistre les résultats de performance dans un fichier CSV"""
    with open(filename, 'w', newline='', encoding='utf-8') as csvfile:
        fieldnames = [
            'user_id', 'email', 'timestamp',
            'page_load_time', 'form_fill_time', 'submit_time', 
            'redirect_time', 'total_time', 'status', 'error_message'
        ]
        writer = csv.DictWriter(csvfile, fieldnames=fieldnames)
        
        writer.writeheader()
        for result in results:
            writer.writerow(result)
    
    print(f"\n✅ Résultats de performance enregistrés dans: {filename}")


def measure_performance_single_user(user_id, email, password):
    """Mesure les performances pour un seul utilisateur"""
    driver = None
    result = {
        'user_id': user_id,
        'email': email,
        'timestamp': datetime.now().strftime('%Y-%m-%d %H:%M:%S.%f'),
        'page_load_time': None,
        'form_fill_time': None,
        'submit_time': None,
        'redirect_time': None,
        'total_time': None,
        'status': 'FAILED',
        'error_message': ''
    }
    
    total_start = time.time()
    
    try:
        driver = get_driver()
        
        # Mesure 1: Temps de chargement de la page
        page_start = time.time()
        driver.get(BASE_URL)
        WebDriverWait(driver, 10).until(
            EC.presence_of_element_located((By.ID, "email"))
        )
        page_load_time = time.time() - page_start
        result['page_load_time'] = round(page_load_time, 3)
        
        # Mesure 2: Temps de remplissage du formulaire
        form_start = time.time()
        email_field = driver.find_element(By.ID, "email")
        password_field = driver.find_element(By.ID, "password")
        email_field.send_keys(email)
        password_field.send_keys(password)
        form_fill_time = time.time() - form_start
        result['form_fill_time'] = round(form_fill_time, 3)
        
        # Mesure 3: Temps de soumission
        submit_start = time.time()
        submit_button = driver.find_element(By.CSS_SELECTOR, "button[type='submit']")
        submit_button.click()
        submit_time = time.time() - submit_start
        result['submit_time'] = round(submit_time, 3)
        
        # Mesure 4: Temps de redirection
        redirect_start = time.time()
        WebDriverWait(driver, 10).until(
            EC.url_contains("/dashboard")
        )
        redirect_time = time.time() - redirect_start
        result['redirect_time'] = round(redirect_time, 3)
        
        # Temps total
        total_time = time.time() - total_start
        result['total_time'] = round(total_time, 3)
        result['status'] = 'SUCCESS'
        
        print(f"✓ User {user_id}: Total={total_time:.3f}s "
              f"(Page={page_load_time:.3f}s, Form={form_fill_time:.3f}s, "
              f"Submit={submit_time:.3f}s, Redirect={redirect_time:.3f}s)")
        
    except Exception as e:
        total_time = time.time() - total_start
        result['total_time'] = round(total_time, 3)
        result['error_message'] = str(e)
        print(f"✗ User {user_id}: FAILED - {str(e)}")
        
    finally:
        if driver:
            driver.quit()
    
    return result


def test_performance_parallel_users(num_users=10):
    """Test de performance avec plusieurs utilisateurs en parallèle"""
    print("=" * 80)
    print(f"TEST DE PERFORMANCE: {num_users} utilisateurs en parallèle")
    print("=" * 80)
    
    test_accounts = []
    user_types = list(TEST_USERS.keys())
    
    for i in range(num_users):
        user_type = user_types[i % len(user_types)]
        user = TEST_USERS[user_type]
        test_accounts.append((i + 1, user["email"], user["password"]))
    
    print(f"\n📊 Mesure des performances pour {num_users} utilisateurs...")
    print(f"⏱️  Début: {datetime.now().strftime('%Y-%m-%d %H:%M:%S')}\n")
    
    start_time = time.time()
    results = []
    
    max_workers = min(num_users, 20)
    
    with ThreadPoolExecutor(max_workers=max_workers) as executor:
        futures = [
            executor.submit(measure_performance_single_user, user_id, email, password)
            for user_id, email, password in test_accounts
        ]
        
        for future in as_completed(futures):
            results.append(future.result())
    
    end_time = time.time()
    total_duration = end_time - start_time
    
    successful_results = [r for r in results if r['status'] == 'SUCCESS']
    
    if successful_results:
        avg_page_load = sum(r['page_load_time'] for r in successful_results) / len(successful_results)
        avg_form_fill = sum(r['form_fill_time'] for r in successful_results) / len(successful_results)
        avg_submit = sum(r['submit_time'] for r in successful_results) / len(successful_results)
        avg_redirect = sum(r['redirect_time'] for r in successful_results) / len(successful_results)
        avg_total = sum(r['total_time'] for r in successful_results) / len(successful_results)
        
        min_total = min(r['total_time'] for r in successful_results)
        max_total = max(r['total_time'] for r in successful_results)
    else:
        avg_page_load = avg_form_fill = avg_submit = avg_redirect = avg_total = 0
        min_total = max_total = 0
    
    successful = len(successful_results)
    failed = len(results) - successful
    
    print("\n" + "=" * 80)
    print("📈 RÉSULTATS DU TEST DE PERFORMANCE")
    print("=" * 80)
    print(f"Nombre total d'utilisateurs: {num_users}")
    print(f"Tests réussis: {successful}")
    print(f"Tests échoués: {failed}")
    print(f"Taux de réussite: {(successful/num_users)*100:.2f}%")
    print(f"\n⏱️  TEMPS MOYENS:")
    print(f"  • Chargement de page: {avg_page_load:.3f}s")
    print(f"  • Remplissage formulaire: {avg_form_fill:.3f}s")
    print(f"  • Soumission: {avg_submit:.3f}s")
    print(f"  • Redirection: {avg_redirect:.3f}s")
    print(f"  • Total moyen: {avg_total:.3f}s")
    print(f"\n📊 STATISTIQUES:")
    print(f"  • Temps minimum: {min_total:.3f}s")
    print(f"  • Temps maximum: {max_total:.3f}s")
    print(f"  • Durée totale du test: {total_duration:.3f}s")
    print("=" * 80)
    
    return results


if __name__ == "__main__":
    # Test avec 10 utilisateurs
    print("\n🔹 EXERCICE 3.1 & 3.2: Test de performance avec 10 utilisateurs\n")
    results_10 = test_performance_parallel_users(10)
    save_performance_results_to_csv(results_10, 'performance_test_10_users.csv')
    
    print("\n\n")
    time.sleep(5)
    
    # Test avec 100 utilisateurs
    print("\n🔹 EXERCICE 3.3: Test de performance avec 100 utilisateurs\n")
    results_100 = test_performance_parallel_users(100)
    save_performance_results_to_csv(results_100, 'performance_test_100_users.csv')
