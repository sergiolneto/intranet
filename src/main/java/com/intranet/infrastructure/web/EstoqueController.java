package com.intranet.infrastructure.web;

import com.intranet.application.service.EstoqueService;
import com.intranet.domain.model.Produto;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;
import java.util.Map;

@RestController
@RequestMapping("/api/estoque")
@CrossOrigin(origins = "http://localhost:3000")
public class EstoqueController {

    private final EstoqueService estoqueService;

    public EstoqueController(EstoqueService estoqueService) {
        this.estoqueService = estoqueService;
    }

    @GetMapping
    public List<Produto> listarTodos() {
        return estoqueService.listarTodos();
    }

    @PostMapping
    public ResponseEntity<?> adicionar(@RequestBody Map<String, Object> payload) {
        try {
            String nome = payload.get("nome").toString();
            String descricao = payload.get("descricao").toString();
            Integer quantidade = Integer.parseInt(payload.get("quantidade").toString());
            Double preco = Double.parseDouble(payload.get("preco").toString());

            Produto produto = estoqueService.adicionarProduto(nome, descricao, quantidade, preco);
            return ResponseEntity.ok(produto);
        } catch (Exception e) {
            return ResponseEntity.badRequest().body("Erro ao adicionar produto: " + e.getMessage());
        }
    }

    @PatchMapping("/{id}/quantidade")
    public ResponseEntity<?> atualizarQuantidade(@PathVariable String id, @RequestBody Map<String, Integer> payload) {
        estoqueService.atualizarQuantidade(id, payload.get("quantidade"));
        return ResponseEntity.ok().build();
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<?> remover(@PathVariable String id) {
        estoqueService.removerProduto(id);
        return ResponseEntity.ok().build();
    }
}
