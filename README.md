# 🏡 Locations Vacances – Projet Laravel

Ce projet est une application web développée avec **Laravel**, **Livewire**, **Breeze**, **Filament** et **Tailwind CSS**, permettant la gestion de locations de vacances avec une interface dédiée aux vacanciers, propriétaires et administrateurs.

---

## 🚀 Fonctionnalités principales

- 🔐 Authentification via Laravel Breeze
- 🧑‍💼 Gestion des rôles : vacancier, propriétaire, administrateur
- 📦 Réservation de propriétés
- 📋 Tableau de bord propriétaire
- 📄 Recapitulatif de réservation
- 🧭 Interface vacancier
- 🛠️ Administration via Filament (`/admin`)

---

## 📚 Structure des routes

URI                      | Rôle requis     | Composant / Contrôleur        | Description                          
|--------------------------|-----------------|-------------------------------|--------------------------------------|
| `/`                      | Public          | `Home`                        | Page d’accueil                       
| `/properties/{id}`       | Public          | `PropertyShow`                | Détail d’une propriété               
| `/mon-espace`            | Vacancier       | `GuestBookings`               | Espace personnel du vacancier        
| `/dashboard`             | Propriétaire    | `OwnerDashboard`              | Tableau de bord du propriétaire      
| `/bookings/{id}/recap`   | Propriétaire    | `BookingRecap`                | Récapitulatif de réservation         
| `/profile`               | Authentifié     | `ProfileController`           | Modification du profil utilisateur   
| `/bookings`              | Authentifié     | `BookingController`           | Gestion des réservations (CRUD)      
| `/properties`            | Propriétaire    | `PropertyController`          | Gestion des propriétés (CRUD sauf index/show) 
| `/properties/create`     | Propriétaire    | `PropertyController@create`   | Formulaire de création de propriété  
| `/properties/{id}/edit`  | Propriétaire    | `PropertyController@edit`     | Formulaire de modification de propriété  
| `/admin`                 | Admin           | Filament                      | Interface d’administration           
| `/login` / `/register`   | Public          | Breeze                        | Authentification et inscription      
| `/logout`                | Authentifié     | Breeze                        | Déconnexion de l’utilisateur         

---

## 🧑‍🔧 Rôles et accès

- **Vacancier** : peut consulter les propriétés, réserver, accéder à son espace.
- **Propriétaire** : peut gérer ses propriétés, consulter les réservations.
- **Admin** : accès complet via Filament.

Les accès sont protégés par des middlewares personnalisés :
- `proprietaire`
- `vacancier`

---

## 🛠️ Technologies utilisées

- Laravel 
- Laravel Breeze
- Livewire
- Tailwind CSS
- Filament (admin)
- PHP 
- CSS
- Javascript
- Litepicker

---

## ⚙️ Seeders

Des seeders sont prets à peupler la base de données pour les users, les bookings et les properties

---

## 📌 Documents

- MCD
- MPD
- Schémas d'ergonomie
- Captures d'écran

---

## 👩‍💻 Auteur

**Christelle Charpinet**