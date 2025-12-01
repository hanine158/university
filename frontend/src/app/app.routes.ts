import { Routes } from '@angular/router';
import { ProfListComponent } from './components/prof-list/prof-list.component';
// هنا نقدر نضيف باقي الـ Components لاحقا

export const routes: Routes = [
  { path: '', redirectTo: 'profs', pathMatch: 'full' },
  { path: 'profs', component: ProfListComponent },
  // { path: 'etudiants', component: EtudiantListComponent },
  // { path: 'salles', component: SalleListComponent },
  // ...
];
