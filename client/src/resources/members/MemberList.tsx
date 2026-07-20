import { List, Datagrid, TextField, EmailField } from 'react-admin';

export const MemberList = () => (
  <List>
    <Datagrid rowClick="edit">
      <TextField source="id" label="ID" />
      <TextField source="nom" label="Nom" />
      <TextField source="prenom" label="Prénom" />
      <EmailField source="telephone" label="Tel" />
      <EmailField source="adresse" label="Adresse" />
      <EmailField source="poste" label="Place" />

    </Datagrid>
  </List>
);