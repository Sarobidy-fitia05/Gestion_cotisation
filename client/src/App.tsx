import {
  Admin,
  Resource,
} from "react-admin";
import { Layout } from "./Layout";
import { dataProvider } from './providers/dataProvider';
import { MemberList } from './resources/members/MemberList';
import { MemberCreate } from './resources/members/MemberCreate';
import { MemberEdit } from './resources/members/MemberEdit';
import { CotisationList } from './resources/cotisations/CotisationList';
import { CotisationCreate } from './resources/cotisations/CotisationCreate';
import { CotisationEdit } from './resources/cotisations/CotisationEdit';
export const App = () => (
  <Admin layout={Layout} dataProvider={dataProvider}>
    <Resource 
      name="members" 
      list={MemberList} 
      create={MemberCreate}
      edit={MemberEdit}
      options={{ label: 'Membres' }}
      />
    <Resource 
      name="cotisations"
      list={CotisationList} 
      options={{ label: 'cotisation' }}
      create={CotisationCreate}
      edit={CotisationEdit}
     
    />
  </Admin>
);
