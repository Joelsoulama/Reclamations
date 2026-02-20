#!/usr/bin/env python3
"""
Script de démonstration rapide des tests
Exécute un test de chaque catégorie pour validation rapide
"""
import sys
import os
import subprocess
import time
from datetime import datetime


def print_banner():
    """Affiche la bannière"""
    print("\n" + "=" * 80)
    print("  🎯 DÉMONSTRATION RAPIDE DES TESTS SELENIUM")
    print("  Plateforme de Réclamations IBAM - TP 2 MIAGE L3")
    print("=" * 80 + "\n")


def run_quick_test(test_path, description):
    """Exécute un test rapide"""
    print(f"\n{'─' * 80}")
    print(f"▶️  {description}")
    print(f"{'─' * 80}\n")
    
    start_time = time.time()
    
    try:
        result = subprocess.run(
            [sys.executable, test_path],
            cwd=os.path.dirname(os.path.abspath(__file__)),
            capture_output=False,
            text=True,
            timeout=120  # 2 minutes max par test
        )
        
        duration = time.time() - start_time
        
        if result.returncode == 0:
            print(f"\n✅ Test réussi en {duration:.2f}s")
            return True
        else:
            print(f"\n❌ Test échoué après {duration:.2f}s")
            return False
            
    except subprocess.TimeoutExpired:
        print(f"\n⏱️  Test timeout après 120s")
        return False
    except Exception as e:
        print(f"\n❌ Erreur: {str(e)}")
        return False


def main():
    """Fonction principale"""
    print_banner()
    
    print("Cette démonstration exécute un test de chaque catégorie.")
    print("Durée estimée : 2-3 minutes\n")
    print("⚠️  Assurez-vous que l'application est démarrée sur http://localhost:8080\n")
    
    input("Appuyez sur Entrée pour commencer la démonstration...")
    
    # Tests à exécuter (un de chaque catégorie)
    demo_tests = [
        ("smoke/test_smoke.py", "🔥 SMOKE TEST - Vérification rapide"),
        ("functional/test_auth_success.py", "✅ TEST FONCTIONNEL - Authentification réussie"),
        ("unit/test_page_title.py", "🔍 TEST UNITAIRE - Vérification des titres"),
    ]
    
    results = []
    start_time = time.time()
    
    for test_path, description in demo_tests:
        success = run_quick_test(test_path, description)
        results.append((description, success))
        time.sleep(1)
    
    total_duration = time.time() - start_time
    
    # Résumé
    print("\n" + "=" * 80)
    print("  📊 RÉSUMÉ DE LA DÉMONSTRATION")
    print("=" * 80 + "\n")
    
    passed = sum(1 for _, success in results if success)
    failed = len(results) - passed
    
    for description, success in results:
        status = "✅ RÉUSSI" if success else "❌ ÉCHOUÉ"
        print(f"  {status} - {description}")
    
    print(f"\n{'─' * 80}")
    print(f"Total: {len(results)} tests")
    print(f"Réussis: {passed}")
    print(f"Échoués: {failed}")
    print(f"Durée: {total_duration:.2f}s")
    print(f"{'─' * 80}\n")
    
    if passed == len(results):
        print("🎉 DÉMONSTRATION RÉUSSIE !")
        print("\nPour exécuter tous les tests (incluant charge et performance) :")
        print("  $ ./run-tests.sh")
        print("  ou")
        print("  $ cd tests_selenium && python3 run_all_tests.py")
    else:
        print("⚠️  CERTAINS TESTS ONT ÉCHOUÉ")
        print("\nVérifiez que :")
        print("  1. L'application est démarrée sur http://localhost:8080")
        print("  2. Les dépendances sont installées (./setup-tests.sh)")
        print("  3. Chrome/Chromium est installé")
    
    print("\n📚 Documentation complète : TESTS_GUIDE.md")
    print("📊 Résumé visuel : TESTS_SUMMARY.txt\n")
    
    return passed == len(results)


if __name__ == "__main__":
    try:
        success = main()
        sys.exit(0 if success else 1)
    except KeyboardInterrupt:
        print("\n\n⚠️  Démonstration interrompue par l'utilisateur")
        sys.exit(1)
