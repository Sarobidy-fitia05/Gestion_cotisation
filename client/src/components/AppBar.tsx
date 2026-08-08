import { AppBar, TitlePortal } from "react-admin";
import Typography from "@mui/material/Typography";

export const appBar = () => (
      <AppBar
        // sx={{
        //     // backgroundColor: "#1789fc",
        //     backgroundColor: "#20557e",
        // }}
    >
        <Typography variant="h6" 
            sx={{
                // color: "#1789fc"
            }}
            >
            Taranaka Voafidy
        </Typography>
        <TitlePortal />
    </AppBar>
);