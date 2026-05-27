package com.intranet.application.service;

import com.intranet.domain.model.Produto;
import com.intranet.infrastructure.repository.EstoqueRepository;
import org.springframework.stereotype.Service;

import java.util.List;
import java.util.UUID;

@Service
public class EstoqueService {

    private final EstoqueRepository repository;

    public EstoqueService(EstoqueRepository repository) {
        this.repository = repository;
    }

    public Produto adicionarProduto(String nome, String descricao, Integer quantidade, Double preco) {
        Produto produto = new Produto();
        produto.setId(UUID.randomUUID().toString());
        produto.setNome(nome);
        produto.setDescricao(descricao);
        produto.setQuantidade(quantidade);
        produto.setPreco(preco);

        repository.save(produto);
        return produto;
    }

    public List<Produto> listarTodos() {
        return repository.findAll();
    }

    public void atualizarQuantidade(String id, Integer novaQuantidade) {
        Produto produto = repository.findById(id);
        if (produto != null) {
            produto.setQuantidade(novaQuantidade);
            repository.update(produto);
        }
    }

    public void removerProduto(String id) {
        repository.delete(id);
    }
}
