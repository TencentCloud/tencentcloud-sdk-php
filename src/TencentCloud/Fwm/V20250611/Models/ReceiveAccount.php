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
namespace TencentCloud\Fwm\V20250611\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 账号信息
 *
 * @method string getUin() 获取<p>租户 uin</p>
 * @method void setUin(string $Uin) 设置<p>租户 uin</p>
 * @method string getNickname() 获取<p>租户名称</p>
 * @method void setNickname(string $Nickname) 设置<p>租户名称</p>
 * @method integer getReceiverType() 获取<p>0=账号uin，1=账号组</p>
 * @method void setReceiverType(integer $ReceiverType) 设置<p>0=账号uin，1=账号组</p>
 * @method array getMembers() 获取<p>只有ReceiverType 是 1 时 才返回账号列表</p>
 * @method void setMembers(array $Members) 设置<p>只有ReceiverType 是 1 时 才返回账号列表</p>
 * @method string getAppId() 获取<p>用户Id</p>
 * @method void setAppId(string $AppId) 设置<p>用户Id</p>
 */
class ReceiveAccount extends AbstractModel
{
    /**
     * @var string <p>租户 uin</p>
     */
    public $Uin;

    /**
     * @var string <p>租户名称</p>
     */
    public $Nickname;

    /**
     * @var integer <p>0=账号uin，1=账号组</p>
     */
    public $ReceiverType;

    /**
     * @var array <p>只有ReceiverType 是 1 时 才返回账号列表</p>
     */
    public $Members;

    /**
     * @var string <p>用户Id</p>
     */
    public $AppId;

    /**
     * @param string $Uin <p>租户 uin</p>
     * @param string $Nickname <p>租户名称</p>
     * @param integer $ReceiverType <p>0=账号uin，1=账号组</p>
     * @param array $Members <p>只有ReceiverType 是 1 时 才返回账号列表</p>
     * @param string $AppId <p>用户Id</p>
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
        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("Nickname",$param) and $param["Nickname"] !== null) {
            $this->Nickname = $param["Nickname"];
        }

        if (array_key_exists("ReceiverType",$param) and $param["ReceiverType"] !== null) {
            $this->ReceiverType = $param["ReceiverType"];
        }

        if (array_key_exists("Members",$param) and $param["Members"] !== null) {
            $this->Members = [];
            foreach ($param["Members"] as $key => $value){
                $obj = new MemberInfo();
                $obj->deserialize($value);
                array_push($this->Members, $obj);
            }
        }

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }
    }
}
