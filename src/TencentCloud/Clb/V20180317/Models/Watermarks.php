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
namespace TencentCloud\Clb\V20180317\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 生文BYOK模型各优先级的分流水位配置。
某优先级的请求到达网关后，若当前BYOK模型的水位到达用户为该优先级配置的分流水位，如有Fallback链路配置，则提前Fallback至其他模型组，以保障更高优先级业务的QoS。
 *
 * @method integer getPriority() 获取<p>欲分流请求的优先级</p><p>取值范围：[0, 2]</p><p>优先级数值越小，优先级越高。例如0即对应P0优先级。支持3档优先级配置。</p>
 * @method void setPriority(integer $Priority) 设置<p>欲分流请求的优先级</p><p>取值范围：[0, 2]</p><p>优先级数值越小，优先级越高。例如0即对应P0优先级。支持3档优先级配置。</p>
 * @method float getWatermark() 获取<p>BYOK模型的分流水位，单位为%（百分比）</p><p>取值范围：[0, 100]</p><p>欲分流的优先级请求到达后，请求的BYOK模型的水位到达此配置值时，将提前分流该优先级的请求至用户配置的Fallback链路上的其他模型。</p>
 * @method void setWatermark(float $Watermark) 设置<p>BYOK模型的分流水位，单位为%（百分比）</p><p>取值范围：[0, 100]</p><p>欲分流的优先级请求到达后，请求的BYOK模型的水位到达此配置值时，将提前分流该优先级的请求至用户配置的Fallback链路上的其他模型。</p>
 */
class Watermarks extends AbstractModel
{
    /**
     * @var integer <p>欲分流请求的优先级</p><p>取值范围：[0, 2]</p><p>优先级数值越小，优先级越高。例如0即对应P0优先级。支持3档优先级配置。</p>
     */
    public $Priority;

    /**
     * @var float <p>BYOK模型的分流水位，单位为%（百分比）</p><p>取值范围：[0, 100]</p><p>欲分流的优先级请求到达后，请求的BYOK模型的水位到达此配置值时，将提前分流该优先级的请求至用户配置的Fallback链路上的其他模型。</p>
     */
    public $Watermark;

    /**
     * @param integer $Priority <p>欲分流请求的优先级</p><p>取值范围：[0, 2]</p><p>优先级数值越小，优先级越高。例如0即对应P0优先级。支持3档优先级配置。</p>
     * @param float $Watermark <p>BYOK模型的分流水位，单位为%（百分比）</p><p>取值范围：[0, 100]</p><p>欲分流的优先级请求到达后，请求的BYOK模型的水位到达此配置值时，将提前分流该优先级的请求至用户配置的Fallback链路上的其他模型。</p>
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
        if (array_key_exists("Priority",$param) and $param["Priority"] !== null) {
            $this->Priority = $param["Priority"];
        }

        if (array_key_exists("Watermark",$param) and $param["Watermark"] !== null) {
            $this->Watermark = $param["Watermark"];
        }
    }
}
