#!/usr/bin/env python3
"""
Script principal pour exécuter tous les tests Selenium
"""
import sys
import os
import subprocess
import time
from datetime import datetime


def print_header(title):
    """Affiche un en-tête formaté"""
    print("\n" + "=" * 80)
    print(f"  {title}")
    print("=" * 80 + "\n")


def run_test(test_path, description):
    """Exécute un test et retourne le résultat"""
    print_header(description)
    print(f"📂 Fichier: {test_path}")
    print(f"⏱️  Début: {datetime.now().strftime('%Y-%m-%d %H:%M:%S')}\n")
    
    start_time = time.time()
    
    try:
        result = subprocess.run(
            [sys.executable, test_path],
            cwd=os.path.dirname(os.path.abspath(__file__)),
            capture_output=False,
            text=True
        )
        
        duration = time.time() - start_time
        
        if result.returncode == 0:
            print(f"\n✅ Test réussi en {duration:.2f}s")
            return True
        else:
            print(f"\n❌ Test échoué après {duration:.2f}s")
            return False
            
    except Exception as e:
        duration = time.time() - start_time
        print(f"\n❌ Erreur lors de l'exécution: {str(e)}")
        print(f"Durée: {duration:.2f}s")
        return False


def main():
    """Fonction principale"""
    print_header("🧪 SUITE DE TESTS SELENIUM - PLATEFORME DE RÉCLAMATIONS")
    
    print("Ce script exécute tous les tests Selenium pour la plateforme.")
    print("Assurez-vous que l'application est démarrée sur http://localhost:8080\n")
    
    # Suppression de l'input pour permettre l'exécution automatique
    print("▶️  Démarrage automatique des tests...\n")
    
    tests = [
        # Smoke Tests
        ("smoke/test_smoke.py", "🔥 SMOKE TESTS - Tests de vérification rapide"),
        
        # Tests Fonctionnels
        ("functional/test_auth_success.py", "✅ TEST FONCTIONNEL - Authentification réussie"),
        ("functional/test_auth_failure.py", "❌ TEST FONCTIONNEL - Authentification échouée"),
        
        # Tests Unitaires
        ("unit/test_page_title.py", "🔍 TEST UNITAIRE - Vérification des titres de page"),
        
        # Tests de Charge
        ("load/test_load_auth.py", "⚡ TEST DE CHARGE - Authentification parallèle"),
        
        # Tests de Performance
        ("performance/test_performance_auth.py", "📊 TEST DE PERFORMANCE - Mesure des temps de réponse"),
    ]
    
    results = []
    start_time = time.time()
    
    for test_path, description in tests:
        success = run_test(test_path, description)
        results.append((description, success))
        time.sleep(2)  # Pause entre les tests
    
    total_duration = time.time() - start_time
    
    # Résumé final
    print_header("📈 RÉSUMÉ FINAL DES TESTS")
    
    passed = sum(1 for _, success in results if success)
    failed = len(results) - passed
    
    print("Résultats par test:\n")
    for description, success in results:
        status = "✅ RÉUSSI" if success else "❌ ÉCHOUÉ"
        print(f"  {status} - {description}")
    
    print(f"\n{'=' * 80}")
    print(f"Total: {len(results)} tests")
    print(f"Réussis: {passed}")
    print(f"Échoués: {failed}")
    print(f"Taux de réussite: {(passed/len(results)*100):.1f}%")
    print(f"Durée totale: {total_duration:.2f}s")
    print(f"{'=' * 80}\n")
    
    if passed == len(results):
        print("🎉 TOUS LES TESTS SONT PASSÉS!")
    else:
        print("⚠️  CERTAINS TESTS ONT ÉCHOUÉ")
    
    return passed == len(results)


if __name__ == "__main__":
    success = main()
    sys.exit(0 if success else 1)
