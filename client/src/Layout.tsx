import type { ReactNode } from "react";
import { Layout as RALayout, CheckForApplicationUpdate } from "react-admin";
import { appBar } from "./components/appBar";

export const Layout = ({ children }: { children: ReactNode }) => (
  <RALayout  appBar={appBar} >
    {children}
    <CheckForApplicationUpdate />
  </RALayout>
);
