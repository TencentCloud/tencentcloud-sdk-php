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
 * 共享账号信息
 *
 * @method integer getAppID() 获取账号 AppID。
 * @method void setAppID(integer $AppID) 设置账号 AppID。
 * @method string getUin() 获取账号 UIN。
 * @method void setUin(string $Uin) 设置账号 UIN。
 * @method string getNickName() 获取账号昵称。
 * @method void setNickName(string $NickName) 设置账号昵称。
 */
class ClusterDefendQuotaShareApp extends AbstractModel
{
    /**
     * @var integer 账号 AppID。
     */
    public $AppID;

    /**
     * @var string 账号 UIN。
     */
    public $Uin;

    /**
     * @var string 账号昵称。
     */
    public $NickName;

    /**
     * @param integer $AppID 账号 AppID。
     * @param string $Uin 账号 UIN。
     * @param string $NickName 账号昵称。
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

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("NickName",$param) and $param["NickName"] !== null) {
            $this->NickName = $param["NickName"];
        }
    }
}
