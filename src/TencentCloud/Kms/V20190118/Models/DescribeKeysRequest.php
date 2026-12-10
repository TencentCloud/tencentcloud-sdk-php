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
namespace TencentCloud\Kms\V20190118\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeKeys请求参数结构体
 *
 * @method array getKeyIds() 获取<p>查询CMK的ID列表，批量查询一次最多支持100个KeyId。可通过查询主密钥列表接口获取或在控制台 CMK 列表查看。</p>
 * @method void setKeyIds(array $KeyIds) 设置<p>查询CMK的ID列表，批量查询一次最多支持100个KeyId。可通过查询主密钥列表接口获取或在控制台 CMK 列表查看。</p>
 * @method MemberAccount getMemberAccount() 获取<p>可信服务成员账号信息,当前账号时管理员或者委派管理员时有效。</p>
 * @method void setMemberAccount(MemberAccount $MemberAccount) 设置<p>可信服务成员账号信息,当前账号时管理员或者委派管理员时有效。</p>
 */
class DescribeKeysRequest extends AbstractModel
{
    /**
     * @var array <p>查询CMK的ID列表，批量查询一次最多支持100个KeyId。可通过查询主密钥列表接口获取或在控制台 CMK 列表查看。</p>
     */
    public $KeyIds;

    /**
     * @var MemberAccount <p>可信服务成员账号信息,当前账号时管理员或者委派管理员时有效。</p>
     */
    public $MemberAccount;

    /**
     * @param array $KeyIds <p>查询CMK的ID列表，批量查询一次最多支持100个KeyId。可通过查询主密钥列表接口获取或在控制台 CMK 列表查看。</p>
     * @param MemberAccount $MemberAccount <p>可信服务成员账号信息,当前账号时管理员或者委派管理员时有效。</p>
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
        if (array_key_exists("KeyIds",$param) and $param["KeyIds"] !== null) {
            $this->KeyIds = $param["KeyIds"];
        }

        if (array_key_exists("MemberAccount",$param) and $param["MemberAccount"] !== null) {
            $this->MemberAccount = new MemberAccount();
            $this->MemberAccount->deserialize($param["MemberAccount"]);
        }
    }
}
