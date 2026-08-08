import {
  Edit,
  SimpleForm,
  TextInput,
} from "react-admin";

export const MemberEdit = () => (
  <Edit>
    <SimpleForm>
      <TextInput source="nom" />
      <TextInput source="prenom" />
      <TextInput source="telephone" />
      <TextInput source="adresse" />
      <TextInput source="poste" />
    </SimpleForm>
  </Edit>
);