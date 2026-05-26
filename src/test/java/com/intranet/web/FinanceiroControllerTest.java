package com.intranet.web;

import com.intranet.application.service.FinanceiroService;
import com.intranet.infrastructure.web.FinanceiroController;
import org.junit.jupiter.api.Test;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.boot.test.autoconfigure.web.servlet.WebMvcTest;
import org.springframework.boot.test.mock.mockito.MockBean;
import org.springframework.test.web.servlet.MockMvc;

import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.post;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.status;

@WebMvcTest(controllers = FinanceiroController.class)
public class FinanceiroControllerTest {

    @Autowired
    private MockMvc mockMvc;

    @MockBean
    private FinanceiroService financeiroService;

    @Test
    public void deveCriarPedidoComSucesso() throws Exception {
        mockMvc.perform(post("/api/financeiro/pedidos")
                .contentType(org.springframework.http.MediaType.APPLICATION_JSON)
                .content("{\"unidadeId\":\"1\",\"item\":\"Papel Sulfite\",\"quantidade\":\"5\"}"))
                .andExpect(status().isOk());
    }
}
