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
 * CLS 接入配置详情
 *
 * @method string getAppId() 获取<p>账号 AppId</p>
 * @method void setAppId(string $AppId) 设置<p>账号 AppId</p>
 * @method string getUin() 获取<p>CLS 账号 UIN</p>
 * @method void setUin(string $Uin) 设置<p>CLS 账号 UIN</p>
 * @method string getRegion() 获取<p>地域</p>
 * @method void setRegion(string $Region) 设置<p>地域</p>
 * @method string getMemberId() 获取<p>成员 ID</p>
 * @method void setMemberId(string $MemberId) 设置<p>成员 ID</p>
 */
class CLSConfigDetailV2 extends AbstractModel
{
    /**
     * @var string <p>账号 AppId</p>
     */
    public $AppId;

    /**
     * @var string <p>CLS 账号 UIN</p>
     */
    public $Uin;

    /**
     * @var string <p>地域</p>
     */
    public $Region;

    /**
     * @var string <p>成员 ID</p>
     */
    public $MemberId;

    /**
     * @param string $AppId <p>账号 AppId</p>
     * @param string $Uin <p>CLS 账号 UIN</p>
     * @param string $Region <p>地域</p>
     * @param string $MemberId <p>成员 ID</p>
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
        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }
    }
}
