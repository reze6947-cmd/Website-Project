import http from 'k6http';
import { sleep } from 'k6';

export let options = {
  vus: 10,
  duration: '30s',
};

export default function () {
  http.get('http://127.0.0.1:8000/login');
  http.get('http://127.0.0.1:8000/dashboard');
  sleep(1);
}
