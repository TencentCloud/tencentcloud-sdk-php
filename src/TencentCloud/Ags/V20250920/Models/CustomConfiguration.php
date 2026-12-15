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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 沙箱自定义配置
 *
 * @method string getImage() 获取<p>镜像地址</p>
 * @method void setImage(string $Image) 设置<p>镜像地址</p>
 * @method string getImageRegistryType() 获取<p>镜像仓库类型：<code>enterprise</code>、<code>personal</code>、<code>custom</code></p><p>枚举值：</p><ul><li>enterprise： tcr 企业容器镜像服务</li><li>personal： ccr 个人容器镜像服务</li></ul>
 * @method void setImageRegistryType(string $ImageRegistryType) 设置<p>镜像仓库类型：<code>enterprise</code>、<code>personal</code>、<code>custom</code></p><p>枚举值：</p><ul><li>enterprise： tcr 企业容器镜像服务</li><li>personal： ccr 个人容器镜像服务</li></ul>
 * @method array getCommand() 获取<p>启动命令</p>
 * @method void setCommand(array $Command) 设置<p>启动命令</p>
 * @method array getArgs() 获取<p>启动参数</p>
 * @method void setArgs(array $Args) 设置<p>启动参数</p>
 * @method array getEnv() 获取<p>环境变量</p>
 * @method void setEnv(array $Env) 设置<p>环境变量</p>
 * @method array getPorts() 获取<p>端口配置</p>
 * @method void setPorts(array $Ports) 设置<p>端口配置</p>
 * @method ResourceConfiguration getResources() 获取<p>资源配置</p>
 * @method void setResources(ResourceConfiguration $Resources) 设置<p>资源配置</p>
 * @method ProbeConfiguration getProbe() 获取<p>探针配置</p>
 * @method void setProbe(ProbeConfiguration $Probe) 设置<p>探针配置</p>
 * @method DNSConfig getDNSConfig() 获取<p>沙箱 DNS 配置</p>
 * @method void setDNSConfig(DNSConfig $DNSConfig) 设置<p>沙箱 DNS 配置</p>
 * @method SecurityContext getSecurityContext() 获取<p>沙箱安全上下文</p>
 * @method void setSecurityContext(SecurityContext $SecurityContext) 设置<p>沙箱安全上下文</p>
 * @method LivenessProbeConfiguration getLivenessProbe() 获取<p>业务容器运行期间的存活探针</p><p>入参限制：仅支持 HTTP GET，必须指定 HttpGet 的路径和端口。</p><p>启动实例时，省略此项会继承工具配置，指定此项会整体替换工具的存活探针。更新工具仅影响后续新启动的实例。重启策略为 Never 时仅保存配置。</p>
 * @method void setLivenessProbe(LivenessProbeConfiguration $LivenessProbe) 设置<p>业务容器运行期间的存活探针</p><p>入参限制：仅支持 HTTP GET，必须指定 HttpGet 的路径和端口。</p><p>启动实例时，省略此项会继承工具配置，指定此项会整体替换工具的存活探针。更新工具仅影响后续新启动的实例。重启策略为 Never 时仅保存配置。</p>
 * @method string getRestartPolicy() 获取<p>业务容器重启策略</p><p>枚举值：</p><ul><li>Always： 存活探测连续失败达到阈值时，按重启配置自动重启业务容器。</li><li>Never： 不自动重启业务容器。当前仅保存存活探针配置，不执行业务存活探测。</li></ul><p>启动实例时，实例指定的策略优先，未指定时沿用工具策略。合并后若已指定 LivenessProbe 或 RestartConfig 且未指定策略，按 Always 处理。三项均未设置时沿用原有规则。</p>
 * @method void setRestartPolicy(string $RestartPolicy) 设置<p>业务容器重启策略</p><p>枚举值：</p><ul><li>Always： 存活探测连续失败达到阈值时，按重启配置自动重启业务容器。</li><li>Never： 不自动重启业务容器。当前仅保存存活探针配置，不执行业务存活探测。</li></ul><p>启动实例时，实例指定的策略优先，未指定时沿用工具策略。合并后若已指定 LivenessProbe 或 RestartConfig 且未指定策略，按 Always 处理。三项均未设置时沿用原有规则。</p>
 * @method RestartConfiguration getRestartConfig() 获取<p>业务容器自动重启的次数限制和退避配置</p><p>启动实例时，未指定的字段沿用工具配置。自动重启需要有效的存活探针。重启策略为 Never 时仅保存配置。</p>
 * @method void setRestartConfig(RestartConfiguration $RestartConfig) 设置<p>业务容器自动重启的次数限制和退避配置</p><p>启动实例时，未指定的字段沿用工具配置。自动重启需要有效的存活探针。重启策略为 Never 时仅保存配置。</p>
 */
class CustomConfiguration extends AbstractModel
{
    /**
     * @var string <p>镜像地址</p>
     */
    public $Image;

    /**
     * @var string <p>镜像仓库类型：<code>enterprise</code>、<code>personal</code>、<code>custom</code></p><p>枚举值：</p><ul><li>enterprise： tcr 企业容器镜像服务</li><li>personal： ccr 个人容器镜像服务</li></ul>
     */
    public $ImageRegistryType;

    /**
     * @var array <p>启动命令</p>
     */
    public $Command;

    /**
     * @var array <p>启动参数</p>
     */
    public $Args;

    /**
     * @var array <p>环境变量</p>
     */
    public $Env;

    /**
     * @var array <p>端口配置</p>
     */
    public $Ports;

    /**
     * @var ResourceConfiguration <p>资源配置</p>
     */
    public $Resources;

    /**
     * @var ProbeConfiguration <p>探针配置</p>
     */
    public $Probe;

    /**
     * @var DNSConfig <p>沙箱 DNS 配置</p>
     */
    public $DNSConfig;

    /**
     * @var SecurityContext <p>沙箱安全上下文</p>
     */
    public $SecurityContext;

    /**
     * @var LivenessProbeConfiguration <p>业务容器运行期间的存活探针</p><p>入参限制：仅支持 HTTP GET，必须指定 HttpGet 的路径和端口。</p><p>启动实例时，省略此项会继承工具配置，指定此项会整体替换工具的存活探针。更新工具仅影响后续新启动的实例。重启策略为 Never 时仅保存配置。</p>
     */
    public $LivenessProbe;

    /**
     * @var string <p>业务容器重启策略</p><p>枚举值：</p><ul><li>Always： 存活探测连续失败达到阈值时，按重启配置自动重启业务容器。</li><li>Never： 不自动重启业务容器。当前仅保存存活探针配置，不执行业务存活探测。</li></ul><p>启动实例时，实例指定的策略优先，未指定时沿用工具策略。合并后若已指定 LivenessProbe 或 RestartConfig 且未指定策略，按 Always 处理。三项均未设置时沿用原有规则。</p>
     */
    public $RestartPolicy;

    /**
     * @var RestartConfiguration <p>业务容器自动重启的次数限制和退避配置</p><p>启动实例时，未指定的字段沿用工具配置。自动重启需要有效的存活探针。重启策略为 Never 时仅保存配置。</p>
     */
    public $RestartConfig;

    /**
     * @param string $Image <p>镜像地址</p>
     * @param string $ImageRegistryType <p>镜像仓库类型：<code>enterprise</code>、<code>personal</code>、<code>custom</code></p><p>枚举值：</p><ul><li>enterprise： tcr 企业容器镜像服务</li><li>personal： ccr 个人容器镜像服务</li></ul>
     * @param array $Command <p>启动命令</p>
     * @param array $Args <p>启动参数</p>
     * @param array $Env <p>环境变量</p>
     * @param array $Ports <p>端口配置</p>
     * @param ResourceConfiguration $Resources <p>资源配置</p>
     * @param ProbeConfiguration $Probe <p>探针配置</p>
     * @param DNSConfig $DNSConfig <p>沙箱 DNS 配置</p>
     * @param SecurityContext $SecurityContext <p>沙箱安全上下文</p>
     * @param LivenessProbeConfiguration $LivenessProbe <p>业务容器运行期间的存活探针</p><p>入参限制：仅支持 HTTP GET，必须指定 HttpGet 的路径和端口。</p><p>启动实例时，省略此项会继承工具配置，指定此项会整体替换工具的存活探针。更新工具仅影响后续新启动的实例。重启策略为 Never 时仅保存配置。</p>
     * @param string $RestartPolicy <p>业务容器重启策略</p><p>枚举值：</p><ul><li>Always： 存活探测连续失败达到阈值时，按重启配置自动重启业务容器。</li><li>Never： 不自动重启业务容器。当前仅保存存活探针配置，不执行业务存活探测。</li></ul><p>启动实例时，实例指定的策略优先，未指定时沿用工具策略。合并后若已指定 LivenessProbe 或 RestartConfig 且未指定策略，按 Always 处理。三项均未设置时沿用原有规则。</p>
     * @param RestartConfiguration $RestartConfig <p>业务容器自动重启的次数限制和退避配置</p><p>启动实例时，未指定的字段沿用工具配置。自动重启需要有效的存活探针。重启策略为 Never 时仅保存配置。</p>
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
        if (array_key_exists("Image",$param) and $param["Image"] !== null) {
            $this->Image = $param["Image"];
        }

        if (array_key_exists("ImageRegistryType",$param) and $param["ImageRegistryType"] !== null) {
            $this->ImageRegistryType = $param["ImageRegistryType"];
        }

        if (array_key_exists("Command",$param) and $param["Command"] !== null) {
            $this->Command = $param["Command"];
        }

        if (array_key_exists("Args",$param) and $param["Args"] !== null) {
            $this->Args = $param["Args"];
        }

        if (array_key_exists("Env",$param) and $param["Env"] !== null) {
            $this->Env = [];
            foreach ($param["Env"] as $key => $value){
                $obj = new EnvVar();
                $obj->deserialize($value);
                array_push($this->Env, $obj);
            }
        }

        if (array_key_exists("Ports",$param) and $param["Ports"] !== null) {
            $this->Ports = [];
            foreach ($param["Ports"] as $key => $value){
                $obj = new PortConfiguration();
                $obj->deserialize($value);
                array_push($this->Ports, $obj);
            }
        }

        if (array_key_exists("Resources",$param) and $param["Resources"] !== null) {
            $this->Resources = new ResourceConfiguration();
            $this->Resources->deserialize($param["Resources"]);
        }

        if (array_key_exists("Probe",$param) and $param["Probe"] !== null) {
            $this->Probe = new ProbeConfiguration();
            $this->Probe->deserialize($param["Probe"]);
        }

        if (array_key_exists("DNSConfig",$param) and $param["DNSConfig"] !== null) {
            $this->DNSConfig = new DNSConfig();
            $this->DNSConfig->deserialize($param["DNSConfig"]);
        }

        if (array_key_exists("SecurityContext",$param) and $param["SecurityContext"] !== null) {
            $this->SecurityContext = new SecurityContext();
            $this->SecurityContext->deserialize($param["SecurityContext"]);
        }

        if (array_key_exists("LivenessProbe",$param) and $param["LivenessProbe"] !== null) {
            $this->LivenessProbe = new LivenessProbeConfiguration();
            $this->LivenessProbe->deserialize($param["LivenessProbe"]);
        }

        if (array_key_exists("RestartPolicy",$param) and $param["RestartPolicy"] !== null) {
            $this->RestartPolicy = $param["RestartPolicy"];
        }

        if (array_key_exists("RestartConfig",$param) and $param["RestartConfig"] !== null) {
            $this->RestartConfig = new RestartConfiguration();
            $this->RestartConfig->deserialize($param["RestartConfig"]);
        }
    }
}
