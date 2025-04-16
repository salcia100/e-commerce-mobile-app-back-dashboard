<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //avatar $table
        $this->call(AvatarSeeder::class);


        //création des roles                                                      /******* */
        $roleClient = Role::firstOrCreate(['name' => 'client','guard_name' => 'api']);              //vérifie si le role existe dans la bd sinon il le crée automatiquement
        $roleVendeur = Role::firstOrCreate(['name' => 'vendeur','guard_name' => 'api']);
        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);


        //liste des permissions
        $permissions=[
            'passer commande',
            'suivre commande',
            'annuler commande',
            'laisser avis',
            'ajouter favoris',
            'recevoir notifications',
            'consulter recommandations',
            'utiliser chat',
            'creer boutique',
            'ajouter produit',
            'modifier produit',
            'supprimer produit',
            'consulter commandes recues',
            'gerer commandes personnalisees',
            'mettre a jour commande',
            'gerer stocks',
            'repondre chat',
            'gerer avis',
            'gerer utilisateurs',
            'gerer vendeurs',
            'moderation avis',
            'superviser transactions',
            'voir statistiques',
            'envoyer notifications',
            'supprimer produit frauduleux',
            'bloquer utilisateur',
            'gerer paiements',];

            //creer des permissions
            foreach ($permissions as $permission) {
                Permission::firstOrCreate(['name' => $permission,'guard_name' => 'api']);   //vérifie si la permission existe dans la bd(tab permission) sinon il le crée automatiquement
            }


            // Attribution des permissions aux rôles
        $roleClient->givePermissionTo([
            'passer commande',
            'suivre commande',
            'annuler commande',
            'laisser avis',
            'ajouter favoris',
            'recevoir notifications',
            'consulter recommandations',
            'utiliser chat'
        ]);

        $roleVendeur->givePermissionTo([
            'recevoir notifications',
            'utiliser chat',
            'creer boutique',
            'ajouter produit',
            'modifier produit',
            'supprimer produit',
            'consulter commandes recues',
            'gerer commandes personnalisees',
            'mettre a jour commande',
            'gerer stocks',
            'repondre chat',
            'gerer avis'
        ]);

        $roleAdmin->givePermissionTo(Permission::all()); // L'admin a toutes les permissions
    }








        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

}
