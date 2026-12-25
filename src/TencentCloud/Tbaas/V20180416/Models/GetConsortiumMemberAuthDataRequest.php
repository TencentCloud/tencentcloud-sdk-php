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
namespace TencentCloud\Tbaas\V20180416\Models;
use TencentCloud\Common\AbstractModel;

/**
 * GetConsortiumMemberAuthData请求参数结构体
 *
 * @method string getModule() 获取<p>模块名</p>
 * @method void setModule(string $Module) 设置<p>模块名</p>
 * @method string getOperation() 获取<p>操作名</p>
 * @method void setOperation(string $Operation) 设置<p>操作名</p>
 * @method string getMemberUin() 获取<p>成员账号ID</p>
 * @method void setMemberUin(string $MemberUin) 设置<p>成员账号ID</p>
 * @method string getMemberAppId() 获取<p>成员APPID</p>
 * @method void setMemberAppId(string $MemberAppId) 设置<p>成员APPID</p>
 */
class GetConsortiumMemberAuthDataRequest extends AbstractModel
{
    /**
     * @var string <p>模块名</p>
     */
    public $Module;

    /**
     * @var string <p>操作名</p>
     */
    public $Operation;

    /**
     * @var string <p>成员账号ID</p>
     */
    public $MemberUin;

    /**
     * @var string <p>成员APPID</p>
     */
    public $MemberAppId;

    /**
     * @param string $Module <p>模块名</p>
     * @param string $Operation <p>操作名</p>
     * @param string $MemberUin <p>成员账号ID</p>
     * @param string $MemberAppId <p>成员APPID</p>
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
        if (array_key_exists("Module",$param) and $param["Module"] !== null) {
            $this->Module = $param["Module"];
        }

        if (array_key_exists("Operation",$param) and $param["Operation"] !== null) {
            $this->Operation = $param["Operation"];
        }

        if (array_key_exists("MemberUin",$param) and $param["MemberUin"] !== null) {
            $this->MemberUin = $param["MemberUin"];
        }

        if (array_key_exists("MemberAppId",$param) and $param["MemberAppId"] !== null) {
            $this->MemberAppId = $param["MemberAppId"];
        }
    }
}
