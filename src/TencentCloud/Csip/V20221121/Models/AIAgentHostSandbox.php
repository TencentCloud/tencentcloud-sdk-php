<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 主机沙箱信息：插件状态为主机级，ModuleStat 为各沙箱模块统计
 *
 * @method string getTrafficPluginInstallStatus() 获取<p>流量沙箱插件安装状态</p><p>枚举值：</p><ul><li>UNINSTALL：未安装</li><li>INSTALLING：安装中</li><li>INSTALLED：已安装</li><li>INSTALL_FAIL：安装失败</li></ul>
 * @method void setTrafficPluginInstallStatus(string $TrafficPluginInstallStatus) 设置<p>流量沙箱插件安装状态</p><p>枚举值：</p><ul><li>UNINSTALL：未安装</li><li>INSTALLING：安装中</li><li>INSTALLED：已安装</li><li>INSTALL_FAIL：安装失败</li></ul>
 * @method string getTrafficPluginActivityTime() 获取<p>流量沙箱插件最近活跃时间</p>
 * @method void setTrafficPluginActivityTime(string $TrafficPluginActivityTime) 设置<p>流量沙箱插件最近活跃时间</p>
 * @method string getTrafficPluginStatus() 获取<p>流量沙箱插件细分状态，安装失败时给出具体原因</p><p>枚举值：</p><ul><li>SUCCESS：成功</li><li>NOT_SUPPORT：cgroup/netns/内核不支持</li><li>CONTAINER_NOT_FOUND：容器未找到</li><li>REQUIRE_RESTART：需重启目标进程</li><li>CA_FAILED：CA 证书安装失败</li><li>EBPF_FAILED：eBPF 挂载失败</li><li>IPTABLE_FAILED：iptables 规则安装失败</li><li>REDIRECT_FAILED：重定向器失效</li></ul>
 * @method void setTrafficPluginStatus(string $TrafficPluginStatus) 设置<p>流量沙箱插件细分状态，安装失败时给出具体原因</p><p>枚举值：</p><ul><li>SUCCESS：成功</li><li>NOT_SUPPORT：cgroup/netns/内核不支持</li><li>CONTAINER_NOT_FOUND：容器未找到</li><li>REQUIRE_RESTART：需重启目标进程</li><li>CA_FAILED：CA 证书安装失败</li><li>EBPF_FAILED：eBPF 挂载失败</li><li>IPTABLE_FAILED：iptables 规则安装失败</li><li>REDIRECT_FAILED：重定向器失效</li></ul>
 * @method string getTrafficPluginMessage() 获取<p>流量沙箱插件状态文案（由细分状态按请求语言生成）</p>
 * @method void setTrafficPluginMessage(string $TrafficPluginMessage) 设置<p>流量沙箱插件状态文案（由细分状态按请求语言生成）</p>
 * @method string getCommandPluginInstallStatus() 获取<p>命令沙箱插件安装状态</p><p>枚举值：</p><ul><li>UNINSTALL：未安装</li><li>INSTALLING：安装中</li><li>INSTALLED：已安装</li><li>INSTALL_FAIL：安装失败</li></ul>
 * @method void setCommandPluginInstallStatus(string $CommandPluginInstallStatus) 设置<p>命令沙箱插件安装状态</p><p>枚举值：</p><ul><li>UNINSTALL：未安装</li><li>INSTALLING：安装中</li><li>INSTALLED：已安装</li><li>INSTALL_FAIL：安装失败</li></ul>
 * @method boolean getAutoHookEnable() 获取<p>流量沙箱自动 hook 开关，true：开启，false：关闭</p>
 * @method void setAutoHookEnable(boolean $AutoHookEnable) 设置<p>流量沙箱自动 hook 开关，true：开启，false：关闭</p>
 * @method array getModuleStat() 获取<p>各沙箱模块统计（ACL/DLP/LLM_AUDIT）</p>
 * @method void setModuleStat(array $ModuleStat) 设置<p>各沙箱模块统计（ACL/DLP/LLM_AUDIT）</p>
 */
class AIAgentHostSandbox extends AbstractModel
{
    /**
     * @var string <p>流量沙箱插件安装状态</p><p>枚举值：</p><ul><li>UNINSTALL：未安装</li><li>INSTALLING：安装中</li><li>INSTALLED：已安装</li><li>INSTALL_FAIL：安装失败</li></ul>
     */
    public $TrafficPluginInstallStatus;

    /**
     * @var string <p>流量沙箱插件最近活跃时间</p>
     */
    public $TrafficPluginActivityTime;

    /**
     * @var string <p>流量沙箱插件细分状态，安装失败时给出具体原因</p><p>枚举值：</p><ul><li>SUCCESS：成功</li><li>NOT_SUPPORT：cgroup/netns/内核不支持</li><li>CONTAINER_NOT_FOUND：容器未找到</li><li>REQUIRE_RESTART：需重启目标进程</li><li>CA_FAILED：CA 证书安装失败</li><li>EBPF_FAILED：eBPF 挂载失败</li><li>IPTABLE_FAILED：iptables 规则安装失败</li><li>REDIRECT_FAILED：重定向器失效</li></ul>
     */
    public $TrafficPluginStatus;

    /**
     * @var string <p>流量沙箱插件状态文案（由细分状态按请求语言生成）</p>
     */
    public $TrafficPluginMessage;

    /**
     * @var string <p>命令沙箱插件安装状态</p><p>枚举值：</p><ul><li>UNINSTALL：未安装</li><li>INSTALLING：安装中</li><li>INSTALLED：已安装</li><li>INSTALL_FAIL：安装失败</li></ul>
     */
    public $CommandPluginInstallStatus;

    /**
     * @var boolean <p>流量沙箱自动 hook 开关，true：开启，false：关闭</p>
     */
    public $AutoHookEnable;

    /**
     * @var array <p>各沙箱模块统计（ACL/DLP/LLM_AUDIT）</p>
     */
    public $ModuleStat;

    /**
     * @param string $TrafficPluginInstallStatus <p>流量沙箱插件安装状态</p><p>枚举值：</p><ul><li>UNINSTALL：未安装</li><li>INSTALLING：安装中</li><li>INSTALLED：已安装</li><li>INSTALL_FAIL：安装失败</li></ul>
     * @param string $TrafficPluginActivityTime <p>流量沙箱插件最近活跃时间</p>
     * @param string $TrafficPluginStatus <p>流量沙箱插件细分状态，安装失败时给出具体原因</p><p>枚举值：</p><ul><li>SUCCESS：成功</li><li>NOT_SUPPORT：cgroup/netns/内核不支持</li><li>CONTAINER_NOT_FOUND：容器未找到</li><li>REQUIRE_RESTART：需重启目标进程</li><li>CA_FAILED：CA 证书安装失败</li><li>EBPF_FAILED：eBPF 挂载失败</li><li>IPTABLE_FAILED：iptables 规则安装失败</li><li>REDIRECT_FAILED：重定向器失效</li></ul>
     * @param string $TrafficPluginMessage <p>流量沙箱插件状态文案（由细分状态按请求语言生成）</p>
     * @param string $CommandPluginInstallStatus <p>命令沙箱插件安装状态</p><p>枚举值：</p><ul><li>UNINSTALL：未安装</li><li>INSTALLING：安装中</li><li>INSTALLED：已安装</li><li>INSTALL_FAIL：安装失败</li></ul>
     * @param boolean $AutoHookEnable <p>流量沙箱自动 hook 开关，true：开启，false：关闭</p>
     * @param array $ModuleStat <p>各沙箱模块统计（ACL/DLP/LLM_AUDIT）</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("TrafficPluginInstallStatus",$param) and $param["TrafficPluginInstallStatus"] !== null) {
            $this->TrafficPluginInstallStatus = $param["TrafficPluginInstallStatus"];
        }

        if (array_key_exists("TrafficPluginActivityTime",$param) and $param["TrafficPluginActivityTime"] !== null) {
            $this->TrafficPluginActivityTime = $param["TrafficPluginActivityTime"];
        }

        if (array_key_exists("TrafficPluginStatus",$param) and $param["TrafficPluginStatus"] !== null) {
            $this->TrafficPluginStatus = $param["TrafficPluginStatus"];
        }

        if (array_key_exists("TrafficPluginMessage",$param) and $param["TrafficPluginMessage"] !== null) {
            $this->TrafficPluginMessage = $param["TrafficPluginMessage"];
        }

        if (array_key_exists("CommandPluginInstallStatus",$param) and $param["CommandPluginInstallStatus"] !== null) {
            $this->CommandPluginInstallStatus = $param["CommandPluginInstallStatus"];
        }

        if (array_key_exists("AutoHookEnable",$param) and $param["AutoHookEnable"] !== null) {
            $this->AutoHookEnable = $param["AutoHookEnable"];
        }

        if (array_key_exists("ModuleStat",$param) and $param["ModuleStat"] !== null) {
            $this->ModuleStat = [];
            foreach ($param["ModuleStat"] as $key => $value){
                $obj = new SandboxHostStat();
                $obj->deserialize($value);
                array_push($this->ModuleStat, $obj);
            }
        }
    }
}
