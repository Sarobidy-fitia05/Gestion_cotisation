import { DataProvider, GetListResult, GetOneResult, CreateResult, UpdateResult, DeleteResult } from 'react-admin';
import api from '../services/api';

// Fonction utilitaire pour deviner le nom du fichier PHP selon la ressource
// Exemple : 'members' -> '/members.php'
const getResourceUrl = (resource: string) => `/${resource}.php`;

export const dataProvider: DataProvider = {
  // 1. Récupérer une liste (ex: pour la table des membres)
  getList: async (resource, params): Promise<GetListResult> => {
    // Tu pourras ajouter la pagination ou les filtres dans l'URL plus tard via params
    const response = await api.get(getResourceUrl(resource));
    
    // React Admin a strictement besoin d'un tableau 'data' et du total d'éléments
    return {
      data: response.data,
      total: response.data.length,
    };
  },

  // 2. Récupérer un seul élément par son ID (ex: pour voir les détails)
  getOne: async (resource, params): Promise<GetOneResult> => {
    const response = await api.get(`${getResourceUrl(resource)}?id=${params.id}`);
    return { data: response.data };
  },

  // 3. Créer un nouvel enregistrement
  create: async (resource, params): Promise<CreateResult> => {
    const response = await api.post(getResourceUrl(resource), params.data);
    return { data: response.data };
  },

  // 4. Mettre à jour un enregistrement existant
  update: async (resource, params): Promise<UpdateResult> => {
    const response = await api.put(`${getResourceUrl(resource)}?id=${params.id}`, params.data);
    return { data: response.data };
  },

  // 5. Supprimer un enregistrement
  delete: async (resource, params): Promise<DeleteResult> => {
    await api.delete(`${getResourceUrl(resource)}?id=${params.id}`);
    return { data: { id: params.id } as any };
  },

  // Ces méthodes sont requises par l'interface DataProvider de React Admin.
  // On les laisse vides ou basiques pour l'instant.
  getMany: async (resource, params) => { return { data: [] }; },
  getManyReference: async (resource, params) => { return { data: [], total: 0 }; },
  updateMany: async (resource, params) => { return { data: [] }; },
  deleteMany: async (resource, params) => { return { data: [] }; },
};