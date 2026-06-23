import { Component } from '@angular/core';
import { RouterOutlet, RouterLink } from '@angular/router';
import { LoginButton } from './contexts/Identity/Presentation/components/login-button/login-button';

@Component({
  selector: 'app-root',
  imports: [RouterOutlet, RouterLink, LoginButton],
  templateUrl: './app.html',
  styleUrl: './app.css'
})
export class App {}
