import {
  Admin,
  Resource,
  ListGuesser,
  EditGuesser,
  ShowGuesser,
} from "react-admin";
import { Layout } from "./Layout";
import { dataProvider } from './providers/dataProvider';
import { MemberList } from './resources/members/MemberList';

export const App = () => (
  <Admin layout={Layout} dataProvider={dataProvider}>
    <Resource name="members" list={MemberList} options={{ label: 'Membres' }} />
  </Admin>
);
