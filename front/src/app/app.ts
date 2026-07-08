import { Component } from '@angular/core';
import { RouterLink } from '@angular/router';
import { AppLayout } from './shared/components/app-layout/app-layout';
import { SideMenu } from './shared/components/side-menu/side-menu';
import { LoginButton } from './contexts/Identity/Presentation/components/login-button/login-button';

@Component({
  selector: 'app-root',
  imports: [RouterLink, AppLayout, SideMenu, LoginButton],
  templateUrl: './app.html',
  styleUrl: './app.css',
})
export class App {}
