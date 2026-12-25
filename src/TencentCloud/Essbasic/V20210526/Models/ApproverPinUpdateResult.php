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
 * 签署方PinCode更新结果
 *
 * @method string getRecipientId() 获取<p>签署方的参与角色 ID，为 32 位字符串</p>
 * @method void setRecipientId(string $RecipientId) 设置<p>签署方的参与角色 ID，为 32 位字符串</p>
 * @method boolean getSuccess() 获取<p>是否成功</p>
 * @method void setSuccess(boolean $Success) 设置<p>是否成功</p>
 * @method string getFailReason() 获取<p>失败原因，仅在更新失败时返回</p>
 * @method void setFailReason(string $FailReason) 设置<p>失败原因，仅在更新失败时返回</p>
 */
class ApproverPinUpdateResult extends AbstractModel
{
    /**
     * @var string <p>签署方的参与角色 ID，为 32 位字符串</p>
     */
    public $RecipientId;

    /**
     * @var boolean <p>是否成功</p>
     */
    public $Success;

    /**
     * @var string <p>失败原因，仅在更新失败时返回</p>
     */
    public $FailReason;

    /**
     * @param string $RecipientId <p>签署方的参与角色 ID，为 32 位字符串</p>
     * @param boolean $Success <p>是否成功</p>
     * @param string $FailReason <p>失败原因，仅在更新失败时返回</p>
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
        if (array_key_exists("RecipientId",$param) and $param["RecipientId"] !== null) {
            $this->RecipientId = $param["RecipientId"];
        }

        if (array_key_exists("Success",$param) and $param["Success"] !== null) {
            $this->Success = $param["Success"];
        }

        if (array_key_exists("FailReason",$param) and $param["FailReason"] !== null) {
            $this->FailReason = $param["FailReason"];
        }
    }
}
