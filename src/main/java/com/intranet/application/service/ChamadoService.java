package com.intranet.application.service;

import com.intranet.domain.model.Chamado;
import com.intranet.infrastructure.repository.ChamadoRepository;
import org.springframework.stereotype.Service;

import java.time.LocalDateTime;
import java.time.format.DateTimeFormatter;
import java.util.UUID;

@Service
public class ChamadoService {

    private final ChamadoRepository repository;
    private final PontoService pontoService;

    public ChamadoService(ChamadoRepository repository, PontoService pontoService) {
        this.repository = repository;
        this.pontoService = pontoService;
    }

    public void abrirChamado(String topico, String assunto, String descricao, String cliente) {
        Chamado chamado = new Chamado();
        chamado.setIdCham(UUID.randomUUID().toString());
        chamado.setTopico(topico);
        chamado.setAssunto(assunto);
        chamado.setDescric(descricao);
        chamado.setCliente(cliente);
        chamado.setDataAbertura(LocalDateTime.now().format(DateTimeFormatter.ofPattern("dd/MM/yyyy HH:mm")));
        chamado.setStatus("Pendente");
        
        repository.save(chamado);
    }

    public java.util.List<Chamado> listarTodos() {
        return repository.findAll();
    }

    public void assumirChamado(String id, String tecnico) {
        Chamado chamado = repository.findById(id);
        if (chamado != null) {
            chamado.setTecnico(tecnico);
            chamado.setStatus("Em andamento");
            repository.update(chamado);
        }
    }

    public void encerrarChamado(String id, String resolucao) {
        Chamado chamado = repository.findById(id);
        if (chamado != null) {
            chamado.setStatus("Concluido");
            chamado.setDescric(chamado.getDescric() + " | Resolução: " + resolucao);
            repository.update(chamado);

            // Award points to the technician
            if (chamado.getTecnico() != null) {
                pontoService.adicionarPontos(chamado.getTecnico(), 50);
            }
        }
    }
}
