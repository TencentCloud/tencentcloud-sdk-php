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
 * ModifyPartitionQueue请求参数结构体
 *
 * @method integer getId() 获取资源队列ID
 * @method void setId(integer $Id) 设置资源队列ID
 * @method string getPartitionCode() 获取分区编码
 * @method void setPartitionCode(string $PartitionCode) 设置分区编码
 * @method string getQueueName() 获取队列编码（不可变 code）：可选。传入时作为与 Id 定位记录的一致性校验键，传入值必须与队列当前 QueueName 一致，不参与更新；携带混合弹性参数（HybridElasticEnabled 或 MaxElasticCu）时必传，否则返回 InvalidParameterValue.QueueNameRequiredForHybridElastic
 * @method void setQueueName(string $QueueName) 设置队列编码（不可变 code）：可选。传入时作为与 Id 定位记录的一致性校验键，传入值必须与队列当前 QueueName 一致，不参与更新；携带混合弹性参数（HybridElasticEnabled 或 MaxElasticCu）时必传，否则返回 InvalidParameterValue.QueueNameRequiredForHybridElastic
 * @method string getAlias() 获取队列别名（显示名）：透传时更新，未透传时保持不变。可与其它队列重复
 * @method void setAlias(string $Alias) 设置队列别名（显示名）：透传时更新，未透传时保持不变。可与其它队列重复
 * @method string getDescription() 获取队列描述
 * @method void setDescription(string $Description) 设置队列描述
 * @method array getResourceUsages() 获取资源规格列表，定义队列的资源类型及大小范围。条件必填：修改配额或队列类型时必传；仅修改弹性上限（只传 MaxElasticCu）时可省略
 * @method void setResourceUsages(array $ResourceUsages) 设置资源规格列表，定义队列的资源类型及大小范围。条件必填：修改配额或队列类型时必传；仅修改弹性上限（只传 MaxElasticCu）时可省略
 * @method integer getQueueType() 获取队列类型：1-独占型，2-共享型。条件必填：修改配额或队列类型时必传；仅修改弹性上限（只传 MaxElasticCu）时可省略
 * @method void setQueueType(integer $QueueType) 设置队列类型：1-独占型，2-共享型。条件必填：修改配额或队列类型时必传；仅修改弹性上限（只传 MaxElasticCu）时可省略
 * @method integer getMaxElasticCu() 获取<p>队列混合弹性上限（CU，可选）：HybridElasticEnabled=true（开通）时必传；只传本字段（不传开关）时仅已开通混合弹性的队列允许修改。须大于 0、为采购对齐单元的整数倍且不超过全局护栏 hybrid_elastic_max_cu。仅传 MaxElasticCu（不传 QueueType / ResourceUsages / HybridElasticEnabled）时只更新上限，不触发队列配额刷新；已有弹性量高于新上限时不会被立即缩减，由后续缩容决策自然回落</p>
 * @method void setMaxElasticCu(integer $MaxElasticCu) 设置<p>队列混合弹性上限（CU，可选）：HybridElasticEnabled=true（开通）时必传；只传本字段（不传开关）时仅已开通混合弹性的队列允许修改。须大于 0、为采购对齐单元的整数倍且不超过全局护栏 hybrid_elastic_max_cu。仅传 MaxElasticCu（不传 QueueType / ResourceUsages / HybridElasticEnabled）时只更新上限，不触发队列配额刷新；已有弹性量高于新上限时不会被立即缩减，由后续缩容决策自然回落</p>
 * @method boolean getHybridElasticEnabled() 获取<p>混合弹性开关（可选）：true=开通混合弹性（须同时传 MaxElasticCu；身份已存在直接生效，否则首开下单，ON 状态队列幂等更新上限）；false=关闭（停止该队列的扩容信号，已有弹性量与机器由缩容自然回落，计量上报不受影响；待回调状态拒绝）。开关操作必须是纯弹性请求：不得与 QueueType / ResourceUsages / Alias / Description 同传。仅独占型非 default 队列允许携带混合弹性参数</p>
 * @method void setHybridElasticEnabled(boolean $HybridElasticEnabled) 设置<p>混合弹性开关（可选）：true=开通混合弹性（须同时传 MaxElasticCu；身份已存在直接生效，否则首开下单，ON 状态队列幂等更新上限）；false=关闭（停止该队列的扩容信号，已有弹性量与机器由缩容自然回落，计量上报不受影响；待回调状态拒绝）。开关操作必须是纯弹性请求：不得与 QueueType / ResourceUsages / Alias / Description 同传。仅独占型非 default 队列允许携带混合弹性参数</p>
 */
class ModifyPartitionQueueRequest extends AbstractModel
{
    /**
     * @var integer 资源队列ID
     */
    public $Id;

    /**
     * @var string 分区编码
     */
    public $PartitionCode;

    /**
     * @var string 队列编码（不可变 code）：可选。传入时作为与 Id 定位记录的一致性校验键，传入值必须与队列当前 QueueName 一致，不参与更新；携带混合弹性参数（HybridElasticEnabled 或 MaxElasticCu）时必传，否则返回 InvalidParameterValue.QueueNameRequiredForHybridElastic
     */
    public $QueueName;

    /**
     * @var string 队列别名（显示名）：透传时更新，未透传时保持不变。可与其它队列重复
     */
    public $Alias;

    /**
     * @var string 队列描述
     */
    public $Description;

    /**
     * @var array 资源规格列表，定义队列的资源类型及大小范围。条件必填：修改配额或队列类型时必传；仅修改弹性上限（只传 MaxElasticCu）时可省略
     */
    public $ResourceUsages;

    /**
     * @var integer 队列类型：1-独占型，2-共享型。条件必填：修改配额或队列类型时必传；仅修改弹性上限（只传 MaxElasticCu）时可省略
     */
    public $QueueType;

    /**
     * @var integer <p>队列混合弹性上限（CU，可选）：HybridElasticEnabled=true（开通）时必传；只传本字段（不传开关）时仅已开通混合弹性的队列允许修改。须大于 0、为采购对齐单元的整数倍且不超过全局护栏 hybrid_elastic_max_cu。仅传 MaxElasticCu（不传 QueueType / ResourceUsages / HybridElasticEnabled）时只更新上限，不触发队列配额刷新；已有弹性量高于新上限时不会被立即缩减，由后续缩容决策自然回落</p>
     */
    public $MaxElasticCu;

    /**
     * @var boolean <p>混合弹性开关（可选）：true=开通混合弹性（须同时传 MaxElasticCu；身份已存在直接生效，否则首开下单，ON 状态队列幂等更新上限）；false=关闭（停止该队列的扩容信号，已有弹性量与机器由缩容自然回落，计量上报不受影响；待回调状态拒绝）。开关操作必须是纯弹性请求：不得与 QueueType / ResourceUsages / Alias / Description 同传。仅独占型非 default 队列允许携带混合弹性参数</p>
     */
    public $HybridElasticEnabled;

    /**
     * @param integer $Id 资源队列ID
     * @param string $PartitionCode 分区编码
     * @param string $QueueName 队列编码（不可变 code）：可选。传入时作为与 Id 定位记录的一致性校验键，传入值必须与队列当前 QueueName 一致，不参与更新；携带混合弹性参数（HybridElasticEnabled 或 MaxElasticCu）时必传，否则返回 InvalidParameterValue.QueueNameRequiredForHybridElastic
     * @param string $Alias 队列别名（显示名）：透传时更新，未透传时保持不变。可与其它队列重复
     * @param string $Description 队列描述
     * @param array $ResourceUsages 资源规格列表，定义队列的资源类型及大小范围。条件必填：修改配额或队列类型时必传；仅修改弹性上限（只传 MaxElasticCu）时可省略
     * @param integer $QueueType 队列类型：1-独占型，2-共享型。条件必填：修改配额或队列类型时必传；仅修改弹性上限（只传 MaxElasticCu）时可省略
     * @param integer $MaxElasticCu <p>队列混合弹性上限（CU，可选）：HybridElasticEnabled=true（开通）时必传；只传本字段（不传开关）时仅已开通混合弹性的队列允许修改。须大于 0、为采购对齐单元的整数倍且不超过全局护栏 hybrid_elastic_max_cu。仅传 MaxElasticCu（不传 QueueType / ResourceUsages / HybridElasticEnabled）时只更新上限，不触发队列配额刷新；已有弹性量高于新上限时不会被立即缩减，由后续缩容决策自然回落</p>
     * @param boolean $HybridElasticEnabled <p>混合弹性开关（可选）：true=开通混合弹性（须同时传 MaxElasticCu；身份已存在直接生效，否则首开下单，ON 状态队列幂等更新上限）；false=关闭（停止该队列的扩容信号，已有弹性量与机器由缩容自然回落，计量上报不受影响；待回调状态拒绝）。开关操作必须是纯弹性请求：不得与 QueueType / ResourceUsages / Alias / Description 同传。仅独占型非 default 队列允许携带混合弹性参数</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("PartitionCode",$param) and $param["PartitionCode"] !== null) {
            $this->PartitionCode = $param["PartitionCode"];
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

        if (array_key_exists("MaxElasticCu",$param) and $param["MaxElasticCu"] !== null) {
            $this->MaxElasticCu = $param["MaxElasticCu"];
        }

        if (array_key_exists("HybridElasticEnabled",$param) and $param["HybridElasticEnabled"] !== null) {
            $this->HybridElasticEnabled = $param["HybridElasticEnabled"];
        }
    }
}
