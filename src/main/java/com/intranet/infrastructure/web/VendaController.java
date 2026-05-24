package com.intranet.infrastructure.web;

import com.intranet.application.service.VendaService;
import com.intranet.domain.model.Venda;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;
import java.util.Map;

@RestController
@RequestMapping("/api/vendas")
@CrossOrigin(origins = "http://localhost:3000")
public class VendaController {

    private final VendaService vendaService;

    public VendaController(VendaService vendaService) {
        this.vendaService = vendaService;
    }

    @GetMapping
    public List<Venda> listarVendas() {
        return vendaService.listarTodas();
    }

    @GetMapping("/vendedor/{vendedor}")
    public List<Venda> listarPorVendedor(@PathVariable String vendedor) {
        return vendaService.listarPorVendedor(vendedor);
    }

    @PostMapping
    public ResponseEntity<?> criarVenda(@RequestBody Map<String, Object> payload) {
        try {
            String vendedor = payload.get("vendedor").toString();
            String cliente = payload.get("cliente").toString();
            String produto = payload.get("produto").toString();
            Double valor = Double.parseDouble(payload.get("valor").toString());
            Integer quantidade = Integer.parseInt(payload.get("quantidade").toString());
            String dataVenda = payload.get("dataVenda").toString();

            Venda venda = vendaService.criarVenda(vendedor, cliente, produto, valor, quantidade, dataVenda);
            return ResponseEntity.ok(venda);
        } catch (Exception e) {
            return ResponseEntity.badRequest().body("Erro ao registrar venda: " + e.getMessage());
        }
    }
}
