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
namespace TencentCloud\Dlc\V20210125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreatePartitionQueue请求参数结构体
 *
 * @method string getPartitionCode() 获取<p>分区编码</p>
 * @method void setPartitionCode(string $PartitionCode) 设置<p>分区编码</p>
 * @method array getResourceUsages() 获取<p>资源规格列表，定义队列的资源类型及大小范围</p>
 * @method void setResourceUsages(array $ResourceUsages) 设置<p>资源规格列表，定义队列的资源类型及大小范围</p>
 * @method integer getQueueType() 获取<p>队列类型：1-独占型，2-共享型</p>
 * @method void setQueueType(integer $QueueType) 设置<p>队列类型：1-独占型，2-共享型</p>
 * @method string getQueueName() 获取<p>队列编码（不可变 code）：透传时按 RFC1123 校验并作为队列的固定标识；未透传时系统自动生成（格式 dlc-rg-xxxxxxxx）。落库后不可修改</p>
 * @method void setQueueName(string $QueueName) 设置<p>队列编码（不可变 code）：透传时按 RFC1123 校验并作为队列的固定标识；未透传时系统自动生成（格式 dlc-rg-xxxxxxxx）。落库后不可修改</p>
 * @method string getAlias() 获取<p>队列别名（显示名）：用户可见、可修改；未提供时等于最终 QueueName。可与其它队列重复</p>
 * @method void setAlias(string $Alias) 设置<p>队列别名（显示名）：用户可见、可修改；未提供时等于最终 QueueName。可与其它队列重复</p>
 * @method string getDescription() 获取<p>队列描述</p>
 * @method void setDescription(string $Description) 设置<p>队列描述</p>
 * @method boolean getHybridElasticEnabled() 获取<p>创建同时开通混合弹性（可选，仅 true 生效）：开通后队列可按需弹性扩容，超出包月配额部分按量计费。仅独占型（QueueType=1）且单一标准 CU 计费项的队列允许开通，共享型携带返回 InvalidParameterValue.HybridQueueNotExclusive</p>
 * @method void setHybridElasticEnabled(boolean $HybridElasticEnabled) 设置<p>创建同时开通混合弹性（可选，仅 true 生效）：开通后队列可按需弹性扩容，超出包月配额部分按量计费。仅独占型（QueueType=1）且单一标准 CU 计费项的队列允许开通，共享型携带返回 InvalidParameterValue.HybridQueueNotExclusive</p>
 * @method integer getMaxElasticCu() 获取<p>混合弹性上限（CU，可选）：HybridElasticEnabled=true 时必传；须大于 0、为采购对齐单元的整数倍且不超过全局护栏 hybrid_elastic_max_cu</p>
 * @method void setMaxElasticCu(integer $MaxElasticCu) 设置<p>混合弹性上限（CU，可选）：HybridElasticEnabled=true 时必传；须大于 0、为采购对齐单元的整数倍且不超过全局护栏 hybrid_elastic_max_cu</p>
 */
class CreatePartitionQueueRequest extends AbstractModel
{
    /**
     * @var string <p>分区编码</p>
     */
    public $PartitionCode;

    /**
     * @var array <p>资源规格列表，定义队列的资源类型及大小范围</p>
     */
    public $ResourceUsages;

    /**
     * @var integer <p>队列类型：1-独占型，2-共享型</p>
     */
    public $QueueType;

    /**
     * @var string <p>队列编码（不可变 code）：透传时按 RFC1123 校验并作为队列的固定标识；未透传时系统自动生成（格式 dlc-rg-xxxxxxxx）。落库后不可修改</p>
     */
    public $QueueName;

    /**
     * @var string <p>队列别名（显示名）：用户可见、可修改；未提供时等于最终 QueueName。可与其它队列重复</p>
     */
    public $Alias;

    /**
     * @var string <p>队列描述</p>
     */
    public $Description;

    /**
     * @var boolean <p>创建同时开通混合弹性（可选，仅 true 生效）：开通后队列可按需弹性扩容，超出包月配额部分按量计费。仅独占型（QueueType=1）且单一标准 CU 计费项的队列允许开通，共享型携带返回 InvalidParameterValue.HybridQueueNotExclusive</p>
     */
    public $HybridElasticEnabled;

    /**
     * @var integer <p>混合弹性上限（CU，可选）：HybridElasticEnabled=true 时必传；须大于 0、为采购对齐单元的整数倍且不超过全局护栏 hybrid_elastic_max_cu</p>
     */
    public $MaxElasticCu;

    /**
     * @param string $PartitionCode <p>分区编码</p>
     * @param array $ResourceUsages <p>资源规格列表，定义队列的资源类型及大小范围</p>
     * @param integer $QueueType <p>队列类型：1-独占型，2-共享型</p>
     * @param string $QueueName <p>队列编码（不可变 code）：透传时按 RFC1123 校验并作为队列的固定标识；未透传时系统自动生成（格式 dlc-rg-xxxxxxxx）。落库后不可修改</p>
     * @param string $Alias <p>队列别名（显示名）：用户可见、可修改；未提供时等于最终 QueueName。可与其它队列重复</p>
     * @param string $Description <p>队列描述</p>
     * @param boolean $HybridElasticEnabled <p>创建同时开通混合弹性（可选，仅 true 生效）：开通后队列可按需弹性扩容，超出包月配额部分按量计费。仅独占型（QueueType=1）且单一标准 CU 计费项的队列允许开通，共享型携带返回 InvalidParameterValue.HybridQueueNotExclusive</p>
     * @param integer $MaxElasticCu <p>混合弹性上限（CU，可选）：HybridElasticEnabled=true 时必传；须大于 0、为采购对齐单元的整数倍且不超过全局护栏 hybrid_elastic_max_cu</p>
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
        if (array_key_exists("PartitionCode",$param) and $param["PartitionCode"] !== null) {
            $this->PartitionCode = $param["PartitionCode"];
        }

        if (array_key_exists("ResourceUsages",$param) and $param["ResourceUsages"] !== null) {
            $this->ResourceUsages = [];
            foreach ($param["ResourceUsages"] as $key => $value){
                $obj = new ResourceUsage();
                $obj->deserialize($value);
                array_push($this->ResourceUsages, $obj);
            }
        }

        if (array_key_exists("QueueType",$param) and $param["QueueType"] !== null) {
            $this->QueueType = $param["QueueType"];
        }

        if (array_key_exists("QueueName",$param) and $param["QueueName"] !== null) {
            $this->QueueName = $param["QueueName"];
        }

        if (array_key_exists("Alias",$param) and $param["Alias"] !== null) {
            $this->Alias = $param["Alias"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("HybridElasticEnabled",$param) and $param["HybridElasticEnabled"] !== null) {
            $this->HybridElasticEnabled = $param["HybridElasticEnabled"];
        }

        if (array_key_exists("MaxElasticCu",$param) and $param["MaxElasticCu"] !== null) {
            $this->MaxElasticCu = $param["MaxElasticCu"];
        }
    }
}
