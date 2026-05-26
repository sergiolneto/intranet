package com.intranet.web;

import com.intranet.application.service.ChamadoService;
import com.intranet.infrastructure.web.ChamadoController;
import org.junit.jupiter.api.Test;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.boot.test.autoconfigure.web.servlet.WebMvcTest;
import org.springframework.boot.test.mock.mockito.MockBean;
import org.springframework.test.web.servlet.MockMvc;

import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.post;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.status;

@WebMvcTest(controllers = ChamadoController.class)
public class ChamadoControllerTest {

    @Autowired
    private MockMvc mockMvc;

    @MockBean
    private ChamadoService chamadoService;

    @Test
    public void deveAbrirChamadoComSucesso() throws Exception {
        mockMvc.perform(post("/api/chamados")
                .contentType(org.springframework.http.MediaType.APPLICATION_JSON)
                .content("{\"topico\":\"Monitor\",\"assunto\":\"Piscando\",\"descricao\":\"O monitor está piscando sem parar\",\"cliente\":\"UserTest\"}"))
                .andExpect(status().isOk());
    }
}
