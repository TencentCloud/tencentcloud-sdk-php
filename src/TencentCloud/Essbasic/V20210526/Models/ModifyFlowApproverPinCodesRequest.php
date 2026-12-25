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
 * ModifyFlowApproverPinCodes请求参数结构体
 *
 * @method Agent getAgent() 获取<p>应用相关信息。 此接口Agent.ProxyOrganizationOpenId、Agent. ProxyOperator.OpenId、Agent.AppId 必填。</p>
 * @method void setAgent(Agent $Agent) 设置<p>应用相关信息。 此接口Agent.ProxyOrganizationOpenId、Agent. ProxyOperator.OpenId、Agent.AppId 必填。</p>
 * @method array getFlowPinCodes() 获取<p>待更新的合同及其签署方PIN码，单次最多100个合同（合同组请传子合同id）</p>
 * @method void setFlowPinCodes(array $FlowPinCodes) 设置<p>待更新的合同及其签署方PIN码，单次最多100个合同（合同组请传子合同id）</p>
 */
class ModifyFlowApproverPinCodesRequest extends AbstractModel
{
    /**
     * @var Agent <p>应用相关信息。 此接口Agent.ProxyOrganizationOpenId、Agent. ProxyOperator.OpenId、Agent.AppId 必填。</p>
     */
    public $Agent;

    /**
     * @var array <p>待更新的合同及其签署方PIN码，单次最多100个合同（合同组请传子合同id）</p>
     */
    public $FlowPinCodes;

    /**
     * @param Agent $Agent <p>应用相关信息。 此接口Agent.ProxyOrganizationOpenId、Agent. ProxyOperator.OpenId、Agent.AppId 必填。</p>
     * @param array $FlowPinCodes <p>待更新的合同及其签署方PIN码，单次最多100个合同（合同组请传子合同id）</p>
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
        if (array_key_exists("Agent",$param) and $param["Agent"] !== null) {
            $this->Agent = new Agent();
            $this->Agent->deserialize($param["Agent"]);
        }

        if (array_key_exists("FlowPinCodes",$param) and $param["FlowPinCodes"] !== null) {
            $this->FlowPinCodes = [];
            foreach ($param["FlowPinCodes"] as $key => $value){
                $obj = new FlowApproverPinCodeInfo();
                $obj->deserialize($value);
                array_push($this->FlowPinCodes, $obj);
            }
        }
    }
}
