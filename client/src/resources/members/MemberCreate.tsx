import { Create, SimpleForm, TextInput, DateInput } from 'react-admin'; 

export const MemberCreate = () => (
    <Create>
        <SimpleForm>
            <TextInput source="nom" />
            <TextInput source="prenom" />
            <TextInput source="telephone" />
            <TextInput source="adresse" />
            <TextInput source="poste" />
            
        </SimpleForm>
    </Create>
);