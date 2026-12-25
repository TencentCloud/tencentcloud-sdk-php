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
 * 合同中多个签署方PinCode信息
 *
 * @method string getFlowId() 获取<p>合同ID</p>
 * @method void setFlowId(string $FlowId) 设置<p>合同ID</p>
 * @method array getApproverPinCodes() 获取<p>签署方PinCode信息</p>
 * @method void setApproverPinCodes(array $ApproverPinCodes) 设置<p>签署方PinCode信息</p>
 */
class FlowApproverPinCodeInfo extends AbstractModel
{
    /**
     * @var string <p>合同ID</p>
     */
    public $FlowId;

    /**
     * @var array <p>签署方PinCode信息</p>
     */
    public $ApproverPinCodes;

    /**
     * @param string $FlowId <p>合同ID</p>
     * @param array $ApproverPinCodes <p>签署方PinCode信息</p>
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

        if (array_key_exists("ApproverPinCodes",$param) and $param["ApproverPinCodes"] !== null) {
            $this->ApproverPinCodes = [];
            foreach ($param["ApproverPinCodes"] as $key => $value){
                $obj = new ApproverPinCode();
                $obj->deserialize($value);
                array_push($this->ApproverPinCodes, $obj);
            }
        }
    }
}
