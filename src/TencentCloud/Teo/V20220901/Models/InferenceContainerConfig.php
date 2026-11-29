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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 推理服务的容器配置。
 *
 * @method string getImageType() 获取<p>镜像类型。取值有：<li>TCR：腾讯云容器镜像服务的镜像。</li></p>
 * @method void setImageType(string $ImageType) 设置<p>镜像类型。取值有：<li>TCR：腾讯云容器镜像服务的镜像。</li></p>
 * @method InferenceTCRRepositoryConfig getTcrRepositoryConfig() 获取<p>TCR 镜像仓库信息。当 ImageType 为 TCR 时必填。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTcrRepositoryConfig(InferenceTCRRepositoryConfig $TcrRepositoryConfig) 设置<p>TCR 镜像仓库信息。当 ImageType 为 TCR 时必填。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStartupCommand() 获取<p>容器启动时执行的命令，未填写时默认使用镜像的 Entrypoint/CMD。最长支持 1024 字符。</p>
 * @method void setStartupCommand(string $StartupCommand) 设置<p>容器启动时执行的命令，未填写时默认使用镜像的 Entrypoint/CMD。最长支持 1024 字符。</p>
 * @method array getEnvironmentVariables() 获取<p>容器运行时的环境变量。最多支持 50 个变量。</p>
 * @method void setEnvironmentVariables(array $EnvironmentVariables) 设置<p>容器运行时的环境变量。最多支持 50 个变量。</p>
 * @method InferenceHealthCheckConfig getHealthCheckConfig() 获取<p>容器健康检查配置。</p>
 * @method void setHealthCheckConfig(InferenceHealthCheckConfig $HealthCheckConfig) 设置<p>容器健康检查配置。</p>
 */
class InferenceContainerConfig extends AbstractModel
{
    /**
     * @var string <p>镜像类型。取值有：<li>TCR：腾讯云容器镜像服务的镜像。</li></p>
     */
    public $ImageType;

    /**
     * @var InferenceTCRRepositoryConfig <p>TCR 镜像仓库信息。当 ImageType 为 TCR 时必填。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TcrRepositoryConfig;

    /**
     * @var string <p>容器启动时执行的命令，未填写时默认使用镜像的 Entrypoint/CMD。最长支持 1024 字符。</p>
     */
    public $StartupCommand;

    /**
     * @var array <p>容器运行时的环境变量。最多支持 50 个变量。</p>
     */
    public $EnvironmentVariables;

    /**
     * @var InferenceHealthCheckConfig <p>容器健康检查配置。</p>
     */
    public $HealthCheckConfig;

    /**
     * @param string $ImageType <p>镜像类型。取值有：<li>TCR：腾讯云容器镜像服务的镜像。</li></p>
     * @param InferenceTCRRepositoryConfig $TcrRepositoryConfig <p>TCR 镜像仓库信息。当 ImageType 为 TCR 时必填。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $StartupCommand <p>容器启动时执行的命令，未填写时默认使用镜像的 Entrypoint/CMD。最长支持 1024 字符。</p>
     * @param array $EnvironmentVariables <p>容器运行时的环境变量。最多支持 50 个变量。</p>
     * @param InferenceHealthCheckConfig $HealthCheckConfig <p>容器健康检查配置。</p>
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
        if (array_key_exists("ImageType",$param) and $param["ImageType"] !== null) {
            $this->ImageType = $param["ImageType"];
        }

        if (array_key_exists("TcrRepositoryConfig",$param) and $param["TcrRepositoryConfig"] !== null) {
            $this->TcrRepositoryConfig = new InferenceTCRRepositoryConfig();
            $this->TcrRepositoryConfig->deserialize($param["TcrRepositoryConfig"]);
        }

        if (array_key_exists("StartupCommand",$param) and $param["StartupCommand"] !== null) {
            $this->StartupCommand = $param["StartupCommand"];
        }

        if (array_key_exists("EnvironmentVariables",$param) and $param["EnvironmentVariables"] !== null) {
            $this->EnvironmentVariables = [];
            foreach ($param["EnvironmentVariables"] as $key => $value){
                $obj = new InferenceEnvironmentVariable();
                $obj->deserialize($value);
                array_push($this->EnvironmentVariables, $obj);
            }
        }

        if (array_key_exists("HealthCheckConfig",$param) and $param["HealthCheckConfig"] !== null) {
            $this->HealthCheckConfig = new InferenceHealthCheckConfig();
            $this->HealthCheckConfig->deserialize($param["HealthCheckConfig"]);
        }
    }
}
