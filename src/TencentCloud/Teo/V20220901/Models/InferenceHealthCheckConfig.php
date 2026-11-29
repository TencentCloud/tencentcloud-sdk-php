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
 * 边缘推理健康检查配置。
 *
 * @method InferenceProbe getStartupProbe() 获取<p>启动探针。</p><p>若不填充，则不配置启动探针检查。</p>
 * @method void setStartupProbe(InferenceProbe $StartupProbe) 设置<p>启动探针。</p><p>若不填充，则不配置启动探针检查。</p>
 * @method InferenceProbe getLivenessProbe() 获取<p>存活探针。</p><p>若不填充，则不配置存活探针检查。</p>
 * @method void setLivenessProbe(InferenceProbe $LivenessProbe) 设置<p>存活探针。</p><p>若不填充，则不配置存活探针检查。</p>
 * @method InferenceProbe getReadinessProbe() 获取<p>就绪探针。</p><p>若不填充，则不配置就绪探针检查。</p>
 * @method void setReadinessProbe(InferenceProbe $ReadinessProbe) 设置<p>就绪探针。</p><p>若不填充，则不配置就绪探针检查。</p>
 */
class InferenceHealthCheckConfig extends AbstractModel
{
    /**
     * @var InferenceProbe <p>启动探针。</p><p>若不填充，则不配置启动探针检查。</p>
     */
    public $StartupProbe;

    /**
     * @var InferenceProbe <p>存活探针。</p><p>若不填充，则不配置存活探针检查。</p>
     */
    public $LivenessProbe;

    /**
     * @var InferenceProbe <p>就绪探针。</p><p>若不填充，则不配置就绪探针检查。</p>
     */
    public $ReadinessProbe;

    /**
     * @param InferenceProbe $StartupProbe <p>启动探针。</p><p>若不填充，则不配置启动探针检查。</p>
     * @param InferenceProbe $LivenessProbe <p>存活探针。</p><p>若不填充，则不配置存活探针检查。</p>
     * @param InferenceProbe $ReadinessProbe <p>就绪探针。</p><p>若不填充，则不配置就绪探针检查。</p>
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
        if (array_key_exists("StartupProbe",$param) and $param["StartupProbe"] !== null) {
            $this->StartupProbe = new InferenceProbe();
            $this->StartupProbe->deserialize($param["StartupProbe"]);
        }

        if (array_key_exists("LivenessProbe",$param) and $param["LivenessProbe"] !== null) {
            $this->LivenessProbe = new InferenceProbe();
            $this->LivenessProbe->deserialize($param["LivenessProbe"]);
        }

        if (array_key_exists("ReadinessProbe",$param) and $param["ReadinessProbe"] !== null) {
            $this->ReadinessProbe = new InferenceProbe();
            $this->ReadinessProbe->deserialize($param["ReadinessProbe"]);
        }
    }
}
