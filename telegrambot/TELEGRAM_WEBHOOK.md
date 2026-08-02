# Configurer le webhook Telegram (avec Herd + Expose)

Étapes à suivre à chaque fois que l'URL publique change (redémarrage du tunnel).

## 1. Vérifier que le site tourne avec Herd

Le site doit déjà être accessible en local sur `telegrambot.test` (Herd le sert automatiquement, pas besoin de `php artisan serve`).

## 2. Lancer le tunnel avec Expose

```bash
herd share telegrambot.test
```

(Si tu utilises le CLI Expose standalone au lieu de Herd Pro : `expose share telegrambot.test`)

Garde ce terminal ouvert tant que le bot doit fonctionner. Copie l'URL publique générée, du type :

```
https://xxxxx.herd.share
```

## 3. Enregistrer le webhook Telegram

```bash
php artisan telegram:set-webhook https://xxxxx.herd.share
```

Cette commande ajoute automatiquement `/telegram/webhook` à l'URL et l'enregistre auprès de l'API Telegram.

Réponse attendue :

```
✅ Webhook set to: https://xxxxx.herd.share/telegram/webhook
```

## 4. Vérifier que le webhook est bien pris en compte (optionnel)

```bash
php artisan tinker
>>> Http::get('https://api.telegram.org/bot' . config('services.telegram.bot_token') . '/getWebhookInfo')->json()
```

## À retenir

- L'URL du tunnel change à chaque redémarrage d'Expose/Herd → il faut refaire l'étape 3 avec la nouvelle URL.
- Ne pas fermer le terminal du tunnel pendant les tests, sinon Telegram ne peut plus joindre l'app.
