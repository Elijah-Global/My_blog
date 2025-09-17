import axios from './api';

export async function getCategories() {
  try {
    const response = await axios.get('/categories');
    // Backend returns categories directly as an array, so access response.data
    return response.data.sort((a, b) => a.name.localeCompare(b.name));
  } catch (error) {
    console.error('Error fetching categories:', error);
    throw error;
  }
}
