const API_URL = import.meta.env.VITE_API_URL ?? 'http://localhost:8000';

export type Paginated<T> = {
  data: T[];
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
};

export type Orgao = { id: number; sigla: string; nome: string; status: string; orcamentos_count?: number };
export type Contrato = {
  id: number;
  numero_contrato: string;
  objeto: string;
  fornecedor: string;
  valor: number;
  inicio_vigencia: string;
  fim_vigencia: string;
  status: string;
  orcamento?: Orcamento;
};
export type Orcamento = {
  id: number;
  ano: number;
  orgao?: Orgao;
  unidade_gestora: string | null;
  programa_nome: string;
  acao_nome: string;
  funcao: string | null;
  subfuncao: string | null;
  natureza_despesa: string | null;
  fonte_recurso: string | null;
  dotacao_inicial: number | null;
  suplementacoes: number;
  anulacoes: number;
  dotacao_atualizada: number | null;
  valor_empenhado: number | null;
  valor_liquidado: number | null;
  valor_pago: number | null;
  saldo: number | null;
  percentual_execucao: number | null;
  status: string;
  revisado: boolean;
  revisado_por: string | null;
  data_revisao: string | null;
  observacao_revisao: string | null;
  contratos?: Contrato[];
};

export async function request<T>(path: string, options: RequestInit = {}): Promise<T> {
  const token = localStorage.getItem('jwt');
  const response = await fetch(`${API_URL}${path}`, {
    ...options,
    headers: {
      'Content-Type': 'application/json',
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
      ...options.headers,
    },
  });

  if (response.status === 401) {
    localStorage.removeItem('jwt');
    localStorage.removeItem('jwt_expires_at');
    if (location.pathname !== '/login') location.assign('/login');
  }

  if (!response.ok) {
    const body = await response.json().catch(() => ({}));
    throw new Error(body.message ?? 'Erro ao acessar API.');
  }

  return response.json();
}

export const formatCurrency = (value: number | string | null | undefined) => {
  if (value === null || value === undefined || value === '') return 'Informacao nao disponivel.';
  return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(Number(value));
};

export const formatPercent = (value: number | string | null | undefined) => {
  if (value === null || value === undefined || value === '') return 'Informacao nao disponivel.';
  return `${Number(value).toFixed(2).replace('.', ',')}%`;
};

export const show = (value: unknown) => (value === null || value === undefined || value === '' ? 'Informacao nao disponivel.' : String(value));
