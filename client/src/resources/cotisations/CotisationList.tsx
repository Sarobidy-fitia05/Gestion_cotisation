import { List, Datagrid, TextField, EmailField, EditButton, DeleteButton } from 'react-admin';
export const CotisationList = () => (
    <List 
  >
    <Datagrid 
    rowClick="show"
      bulkActionButtons={false}
      sx={{
        '& .RaDatagrid-headerCell': {
          background: 'red',
          color: '#1c1c1c',
          fontWeight: 600,
          fontSize: 12,
          textTransform: 'uppercase',
          letterSpacing: 0.5,
          borderBottom: '1px solid rgba(255,255,255,0.06)',
          width: ''
        },
        
      }}
    >
        <TextField source="id" label="ID" />

      <TextField source="nom" label="Nom" />
      <TextField source="prenom" label="Prénom" />

      <TextField source="montant" label="Montant" />
      <TextField source="type" label="Type" />
      <TextField source="statut" label="Statut" />
      <TextField
        source="type_cotisation"
        label="Type de cotisation"
      />

      <EditButton label="" />
      <DeleteButton label="" />
    </Datagrid>
  </List>
);