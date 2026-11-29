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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 直连目录创建后的自动元数据采集配置。
 *
 * @method string getResourceGroupId() 获取计算资源ID，必填；目录落库后由采集编排校验，资源可用性及网络等由采集流程校验。
 * @method void setResourceGroupId(string $ResourceGroupId) 设置计算资源ID，必填；目录落库后由采集编排校验，资源可用性及网络等由采集流程校验。
 * @method MetaCollectTriggerConfig getTriggerConfig() 获取采集调度配置，必填；复用现有 MetaCollectTriggerConfig，目录落库后由既有采集校验。
 * @method void setTriggerConfig(MetaCollectTriggerConfig $TriggerConfig) 设置采集调度配置，必填；复用现有 MetaCollectTriggerConfig，目录落库后由既有采集校验。
 */
class CatalogAutoCollectConfig extends AbstractModel
{
    /**
     * @var string 计算资源ID，必填；目录落库后由采集编排校验，资源可用性及网络等由采集流程校验。
     */
    public $ResourceGroupId;

    /**
     * @var MetaCollectTriggerConfig 采集调度配置，必填；复用现有 MetaCollectTriggerConfig，目录落库后由既有采集校验。
     */
    public $TriggerConfig;

    /**
     * @param string $ResourceGroupId 计算资源ID，必填；目录落库后由采集编排校验，资源可用性及网络等由采集流程校验。
     * @param MetaCollectTriggerConfig $TriggerConfig 采集调度配置，必填；复用现有 MetaCollectTriggerConfig，目录落库后由既有采集校验。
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
        if (array_key_exists("ResourceGroupId",$param) and $param["ResourceGroupId"] !== null) {
            $this->ResourceGroupId = $param["ResourceGroupId"];
        }

        if (array_key_exists("TriggerConfig",$param) and $param["TriggerConfig"] !== null) {
            $this->TriggerConfig = new MetaCollectTriggerConfig();
            $this->TriggerConfig->deserialize($param["TriggerConfig"]);
        }
    }
}
