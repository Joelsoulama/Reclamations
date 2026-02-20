"""
Test Smoke - Vérification rapide des fonctionnalités critiques
"""
import sys
import os
import time
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

# Ajouter le répertoire parent au path
sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
from config import get_driver, BASE_URL, TEST_USERS


def smoke_test_application_accessible():
    """Smoke Test 1: L'application est accessible"""
    driver = get_driver()
    
    try:
        print("🔥 [SMOKE 1] Vérification de l'accessibilité de l'application...")
        driver.get(BASE_URL)
        
        # Vérifier que la page se charge
        WebDriverWait(driver, 10).until(
            EC.presence_of_element_located((By.TAG_NAME, "body"))
        )
        
        assert driver.current_url in [BASE_URL, BASE_URL + "/"], \
            f"URL incorrecte: {driver.current_url}"
        
        print("   ✅ Application accessible")
        return True
        
    except Exception as e:
        print(f"   ❌ ÉCHEC: {str(e)}")
        return False
    finally:
        driver.quit()


def smoke_test_login_form_exists():
    """Smoke Test 2: Le formulaire de connexion existe"""
    driver = get_driver()
    
    try:
        print("🔥 [SMOKE 2] Vérification de l'existence du formulaire de connexion...")
        driver.get(BASE_URL)
        
        # Vérifier les éléments critiques
        email_field = WebDriverWait(driver, 10).until(
            EC.presence_of_element_located((By.ID, "email"))
        )
        password_field = driver.find_element(By.ID, "password")
        submit_button = driver.find_element(By.CSS_SELECTOR, "button[type='submit']")
        
        assert email_field.is_displayed(), "Champ email non visible"
        assert password_field.is_displayed(), "Champ mot de passe non visible"
        assert submit_button.is_displayed(), "Bouton de connexion non visible"
        
        print("   ✅ Formulaire de connexion présent et complet")
        return True
        
    except Exception as e:
        print(f"   ❌ ÉCHEC: {str(e)}")
        return False
    finally:
        driver.quit()


def smoke_test_login_works():
    """Smoke Test 3: La connexion fonctionne"""
    driver = get_driver()
    
    try:
        print("🔥 [SMOKE 3] Vérification de la fonctionnalité de connexion...")
        driver.get(BASE_URL)
        
        # Connexion avec un compte de test
        user = TEST_USERS["etudiant"]
        
        email_field = WebDriverWait(driver, 10).until(
            EC.presence_of_element_located((By.ID, "email"))
        )
        password_field = driver.find_element(By.ID, "password")
        
        email_field.send_keys(user["email"])
        password_field.send_keys(user["password"])
        
        submit_button = driver.find_element(By.CSS_SELECTOR, "button[type='submit']")
        submit_button.click()
        
        # Vérifier la redirection
        WebDriverWait(driver, 10).until(
            EC.url_contains("/dashboard")
        )
        
        assert "/dashboard" in driver.current_url, "Redirection vers dashboard échouée"
        
        print("   ✅ Connexion fonctionnelle")
        return True
        
    except Exception as e:
        print(f"   ❌ ÉCHEC: {str(e)}")
        return False
    finally:
        driver.quit()


def smoke_test_logout_works():
    """Smoke Test 4: La déconnexion fonctionne"""
    driver = get_driver()
    
    try:
        print("🔥 [SMOKE 4] Vérification de la fonctionnalité de déconnexion...")
        driver.get(BASE_URL)
        
        # Connexion
        user = TEST_USERS["etudiant"]
        email_field = WebDriverWait(driver, 10).until(
            EC.presence_of_element_located((By.ID, "email"))
        )
        password_field = driver.find_element(By.ID, "password")
        
        email_field.send_keys(user["email"])
        password_field.send_keys(user["password"])
        
        submit_button = driver.find_element(By.CSS_SELECTOR, "button[type='submit']")
        submit_button.click()
        
        WebDriverWait(driver, 10).until(
            EC.url_contains("/dashboard")
        )
        
        # Déconnexion
        logout_button = WebDriverWait(driver, 10).until(
            EC.element_to_be_clickable((By.CSS_SELECTOR, "form[action*='logout'] button"))
        )
        logout_button.click()
        
        # Vérifier la redirection vers la page de connexion
        WebDriverWait(driver, 10).until(
            EC.presence_of_element_located((By.ID, "email"))
        )
        
        assert driver.current_url in [BASE_URL, BASE_URL + "/"], \
            "Redirection après déconnexion échouée"
        
        print("   ✅ Déconnexion fonctionnelle")
        return True
        
    except Exception as e:
        print(f"   ❌ ÉCHEC: {str(e)}")
        return False
    finally:
        driver.quit()


def smoke_test_invalid_login_rejected():
    """Smoke Test 5: Les identifiants invalides sont rejetés"""
    driver = get_driver()
    
    try:
        print("🔥 [SMOKE 5] Vérification du rejet des identifiants invalides...")
        driver.get(BASE_URL)
        
        email_field = WebDriverWait(driver, 10).until(
            EC.presence_of_element_located((By.ID, "email"))
        )
        password_field = driver.find_element(By.ID, "password")
        
        email_field.send_keys("invalid@test.com")
        password_field.send_keys("wrongpassword")
        
        submit_button = driver.find_element(By.CSS_SELECTOR, "button[type='submit']")
        submit_button.click()
        
        time.sleep(2)
        
        # Vérifier qu'on reste sur la page de connexion
        assert driver.current_url in [BASE_URL, BASE_URL + "/"], \
            "L'utilisateur a été redirigé malgré des identifiants invalides"
        
        # Vérifier la présence d'un message d'erreur
        error_message = WebDriverWait(driver, 5).until(
            EC.presence_of_element_located((By.CSS_SELECTOR, ".text-red-600, .text-sm.text-red-600"))
        )
        assert error_message.is_displayed(), "Message d'erreur non affiché"
        
        print("   ✅ Identifiants invalides correctement rejetés")
        return True
        
    except Exception as e:
        print(f"   ❌ ÉCHEC: {str(e)}")
        return False
    finally:
        driver.quit()


def run_smoke_tests():
    """Exécute tous les tests smoke"""
    print("=" * 80)
    print("🔥 SMOKE TESTS - Vérification des fonctionnalités critiques")
    print("=" * 80)
    print("\nLes smoke tests vérifient rapidement que l'application fonctionne.")
    print("Si un test échoue, l'application a un problème critique.\n")
    
    tests = [
        smoke_test_application_accessible,
        smoke_test_login_form_exists,
        smoke_test_login_works,
        smoke_test_logout_works,
        smoke_test_invalid_login_rejected
    ]
    
    results = []
    
    for test in tests:
        result = test()
        results.append(result)
        time.sleep(1)
    
    # Résumé
    print("\n" + "=" * 80)
    print("📊 RÉSUMÉ DES SMOKE TESTS")
    print("=" * 80)
    
    passed = sum(results)
    total = len(results)
    
    print(f"Tests réussis: {passed}/{total}")
    print(f"Tests échoués: {total - passed}/{total}")
    
    if passed == total:
        print("\n✅ TOUS LES SMOKE TESTS SONT PASSÉS")
        print("L'application est prête pour des tests plus approfondis.")
    else:
        print("\n❌ CERTAINS SMOKE TESTS ONT ÉCHOUÉ")
        print("L'application a des problèmes critiques qui doivent être résolus.")
    
    print("=" * 80)
    
    return passed == total


if __name__ == "__main__":
    success = run_smoke_tests()
    sys.exit(0 if success else 1)
