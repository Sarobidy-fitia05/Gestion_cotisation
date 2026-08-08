import {
  Create,
  SimpleForm,
  NumberInput,
  SelectInput,
  ReferenceInput,
} from "react-admin";


export const CotisationCreate = () => (
   <Create title="Ajouter une cotisation">
    <SimpleForm>

      <NumberInput
        source="montant"
        label="Montant"
        required
      />

      <ReferenceInput
        source="member_id"
        reference="members"
        label="Membre"
      >
        <SelectInput
          optionText={(record) =>
            `${record.nom} ${record.prenom}`
          }
          optionValue="id"
          label="Membre"
          required
        />
      </ReferenceInput>

      <SelectInput
        source="type"
        label="Type"
        choices={[
          { id: "une_semaine", name: "une_semaine" },
          { id: "deux_semaine", name: "deux_semaine" },
          { id: "trois_semaine", name: "trois_semaine" },
          { id: "Mensuelle", name: "Mensuelle" },
          { id: "Annuelle", name: "Annuelle" },
        ]}
        required
      />

      <SelectInput
        source="statut"
        label="Statut"
        choices={[
          { id: "Payé", name: "Payé" },
          { id: "Non payé", name: "Non payé" },
        ]}
        required
      />

      <SelectInput
        source="type_cotisation"
        label="Type de cotisation"
        choices={[
          { id: "individuel", name: "individuel" },
          { id: "Groupe", name: "Groupe" },
        ]}
        required
      />

    </SimpleForm>
  </Create>
);