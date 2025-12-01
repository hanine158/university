import { bootstrapApplication } from '@angular/platform-browser';
import { provideRouter } from '@angular/router';
import { provideHttpClient } from '@angular/common/http';
import { AppComponent } from './app/app.component';
import { ProfListComponent } from './app/components/prof-list/prof-list.component';

bootstrapApplication(AppComponent, {
  providers: [
    provideRouter([
      { path: 'profs', component: ProfListComponent },
      { path: '', redirectTo: 'profs', pathMatch: 'full' }
    ]),
    provideHttpClient() // <-- juste ça suffit
  ]
}).catch(err => console.error(err));
