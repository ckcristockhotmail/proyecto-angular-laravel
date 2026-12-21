export interface Persona {
  id: number;
  nombre: string;
  foto?: string;
  estadoEconomico: 'me_debe' | 'le_debo' | 'saldado';
}