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
namespace TencentCloud\Essbasic\V20210526\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 合同签署方PInCode更新结果
同一合同下各签署方独立成败，允许部分成功
 *
 * @method string getFlowId() 获取<p>合同ID</p>
 * @method void setFlowId(string $FlowId) 设置<p>合同ID</p>
 * @method integer getResultStatus() 获取<p>此合同下签署人PinCode更新汇总结果状态</p><p>枚举值：</p><ul><li>0： 全部成功</li><li>1： 部分成功 </li><li>2： 全部失败</li></ul>
 * @method void setResultStatus(integer $ResultStatus) 设置<p>此合同下签署人PinCode更新汇总结果状态</p><p>枚举值：</p><ul><li>0： 全部成功</li><li>1： 部分成功 </li><li>2： 全部失败</li></ul>
 * @method array getApproverResults() 获取<p>此合同下所有签署人PinCode更新的具体结果</p>
 * @method void setApproverResults(array $ApproverResults) 设置<p>此合同下所有签署人PinCode更新的具体结果</p>
 */
class FlowPinUpdateResult extends AbstractModel
{
    /**
     * @var string <p>合同ID</p>
     */
    public $FlowId;

    /**
     * @var integer <p>此合同下签署人PinCode更新汇总结果状态</p><p>枚举值：</p><ul><li>0： 全部成功</li><li>1： 部分成功 </li><li>2： 全部失败</li></ul>
     */
    public $ResultStatus;

    /**
     * @var array <p>此合同下所有签署人PinCode更新的具体结果</p>
     */
    public $ApproverResults;

    /**
     * @param string $FlowId <p>合同ID</p>
     * @param integer $ResultStatus <p>此合同下签署人PinCode更新汇总结果状态</p><p>枚举值：</p><ul><li>0： 全部成功</li><li>1： 部分成功 </li><li>2： 全部失败</li></ul>
     * @param array $ApproverResults <p>此合同下所有签署人PinCode更新的具体结果</p>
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
        if (array_key_exists("FlowId",$param) and $param["FlowId"] !== null) {
            $this->FlowId = $param["FlowId"];
        }

        if (array_key_exists("ResultStatus",$param) and $param["ResultStatus"] !== null) {
            $this->ResultStatus = $param["ResultStatus"];
        }

        if (array_key_exists("ApproverResults",$param) and $param["ApproverResults"] !== null) {
            $this->ApproverResults = [];
            foreach ($param["ApproverResults"] as $key => $value){
                $obj = new ApproverPinUpdateResult();
                $obj->deserialize($value);
                array_push($this->ApproverResults, $obj);
            }
        }
    }
}
