import { DataProvider, GetListResult, GetOneResult, CreateResult, UpdateResult, DeleteResult } from 'react-admin';
import api from '../services/api';

const getResourceUrl = (resource: string) => `/${resource}.php`;

export const dataProvider: DataProvider = {
  // 1. Récupérer une listea
  getList: async (resource, params): Promise<GetListResult> => {
    const response = await api.get(getResourceUrl(resource));
    return {
      data: response.data,
      total: response.data.length,
    };
  },

  // 2. Récupérer un seul élément
  getOne: async (resource, params): Promise<GetOneResult> => {
    const response = await api.get(`${getResourceUrl(resource)}?id=${params.id}`);
    return { data: response.data };
  },

  // 3. Créer un nouvel enregistrement (Mis à jour pour la photo)
  // create: async (resource, params): Promise<CreateResult> => {
  //   const data = params.data;
  //     console.log("========== DONNÉES CREATE ==========");
  // console.log(data);
  // console.log("====================================");

  //   // Détection de la présence d'une photo/fichier
  //   if (data.photo && data.photo.rawFile instanceof File) {
  //     const formData = new FormData();

  //     // Injection de tous les champs dans le FormData
  //     Object.keys(data).forEach((key) => {
  //       if (key === 'photo') {
  //         // On extrait le fichier binaire natif
  //         formData.append('photo', data.photo.rawFile);
  //       } else if (data[key] !== undefined && data[key] !== null) {
  //         formData.append(key, data[key]);
  //       }
  //     });

  //     // Envoi Multipart via Axios
  //     const response = await api.post(getResourceUrl(resource), formData, {
  //       headers: {
  //         'Content-Type': 'multipart/form-data',
  //       },
  //     });

  //     return { data: response.data };
  //   }

  //   // Envoi classique (JSON) s'il n'y a pas de fichier
  //   const response = await api.post(getResourceUrl(resource), data);
  //   return { data: response.data };
  // },

create: async (resource, params): Promise => {
  const data = params.data;


  try {
    const response = await api.post(
      getResourceUrl(resource),
      data
    );

    return {
      data: response.data
    };

  } catch (error: any) {
    throw error;
  }
},


  // 4. Mettre à jour un enregistrement
  // update: async (resource, params): Promise<UpdateResult> => {
  //   // Astuce PHP : PHP ne lit pas naturellement multipart/form-data lors des requêtes PUT.
  //   // Si vous devez gérer l'upload de photo lors d'un update, il vaut mieux faire un POST avec un header 'X-HTTP-Method-Override: PUT' ou envoyer du JSON/Base64.
  //   const response = await api.put(`${getResourceUrl(resource)}?id=${params.id}`, params.data);
  //   return { data: response.data };
  // },


  update: async (resource, params) => {

        const data = {
            ...params.data,
            id: params.id,
        };

        console.log("========== UPDATE ==========");
        console.log("ID :", params.id);
        console.log("DATA :", data);

        const response = await api.put(
            getResourceUrl(resource),
            data
        );

        console.log("RESPONSE PHP :", response.data);

        return {
            data: response.data,
        };
    },
  // 5. Supprimer un enregistrement
  // delete: async (resource, params): Promise<DeleteResult> => {
  //   await api.delete(`${getResourceUrl(resource)}?id=${params.id}`);
  //   return { data: { id: params.id } as any };
  // },

  // getMany: async () => ({ data: [] }),
  // getManyReference: async () => ({ data: [], total: 0 }),
  // updateMany: async () => ({ data: [] }),
  // deleteMany: async () => ({ data: [] }),

  delete: async (resource, params) => {

  console.log("========== DELETE ==========");
  console.log("ID :", params.id);

  const response = await api.delete(
    getResourceUrl(resource),
    {
      data: {
        id: params.id,
      },
    }
  );

  console.log("RESPONSE PHP :", response.data);

  return {
    data: response.data,
  };
},
};