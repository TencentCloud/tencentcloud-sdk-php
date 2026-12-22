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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 任务扫描失败原因
 *
 * @method integer getAppID() 获取<p>用户AppID</p>
 * @method void setAppID(integer $AppID) 设置<p>用户AppID</p>
 * @method string getNickname() 获取<p>用户昵称</p>
 * @method void setNickname(string $Nickname) 设置<p>用户昵称</p>
 * @method string getReason() 获取<p>失败原因</p>
 * @method void setReason(string $Reason) 设置<p>失败原因</p>
 */
class TaskFailedReason extends AbstractModel
{
    /**
     * @var integer <p>用户AppID</p>
     */
    public $AppID;

    /**
     * @var string <p>用户昵称</p>
     */
    public $Nickname;

    /**
     * @var string <p>失败原因</p>
     */
    public $Reason;

    /**
     * @param integer $AppID <p>用户AppID</p>
     * @param string $Nickname <p>用户昵称</p>
     * @param string $Reason <p>失败原因</p>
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
        if (array_key_exists("AppID",$param) and $param["AppID"] !== null) {
            $this->AppID = $param["AppID"];
        }

        if (array_key_exists("Nickname",$param) and $param["Nickname"] !== null) {
            $this->Nickname = $param["Nickname"];
        }

        if (array_key_exists("Reason",$param) and $param["Reason"] !== null) {
            $this->Reason = $param["Reason"];
        }
    }
}
