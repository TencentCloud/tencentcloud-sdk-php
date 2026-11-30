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
namespace TencentCloud\Ess\V20201111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 催办接口返回的详细信息。
 *
 * @method boolean getCanRemind() 获取<p>合同流程是否可以催办：<br>true - 可以，false - 不可以。<br>若无法催办，将返回RemindMessage以解释原因。</p>
 * @method void setCanRemind(boolean $CanRemind) 设置<p>合同流程是否可以催办：<br>true - 可以，false - 不可以。<br>若无法催办，将返回RemindMessage以解释原因。</p>
 * @method string getFlowId() 获取<p>合同流程ID，为32位字符串。</p>
 * @method void setFlowId(string $FlowId) 设置<p>合同流程ID，为32位字符串。</p>
 * @method string getRemindMessage() 获取<p>在合同流程无法催办的情况下，系统将返回RemindMessage以阐述原因。</p>
 * @method void setRemindMessage(string $RemindMessage) 设置<p>在合同流程无法催办的情况下，系统将返回RemindMessage以阐述原因。</p>
 */
class RemindFlowRecords extends AbstractModel
{
    /**
     * @var boolean <p>合同流程是否可以催办：<br>true - 可以，false - 不可以。<br>若无法催办，将返回RemindMessage以解释原因。</p>
     */
    public $CanRemind;

    /**
     * @var string <p>合同流程ID，为32位字符串。</p>
     */
    public $FlowId;

    /**
     * @var string <p>在合同流程无法催办的情况下，系统将返回RemindMessage以阐述原因。</p>
     */
    public $RemindMessage;

    /**
     * @param boolean $CanRemind <p>合同流程是否可以催办：<br>true - 可以，false - 不可以。<br>若无法催办，将返回RemindMessage以解释原因。</p>
     * @param string $FlowId <p>合同流程ID，为32位字符串。</p>
     * @param string $RemindMessage <p>在合同流程无法催办的情况下，系统将返回RemindMessage以阐述原因。</p>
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
        if (array_key_exists("CanRemind",$param) and $param["CanRemind"] !== null) {
            $this->CanRemind = $param["CanRemind"];
        }

        if (array_key_exists("FlowId",$param) and $param["FlowId"] !== null) {
            $this->FlowId = $param["FlowId"];
        }

        if (array_key_exists("RemindMessage",$param) and $param["RemindMessage"] !== null) {
            $this->RemindMessage = $param["RemindMessage"];
        }
    }
}
