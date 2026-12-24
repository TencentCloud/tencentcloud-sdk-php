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
 * DescribeLogAnalysisKafkaInstances请求参数结构体
 *
 * @method string getCkafkaUin() 获取<p>CKafka 资源所属账号的 UIN。当前账号调用时必须与登录账号 UIN 一致。</p>
 * @method void setCkafkaUin(string $CkafkaUin) 设置<p>CKafka 资源所属账号的 UIN。当前账号调用时必须与登录账号 UIN 一致。</p>
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 */
class DescribeLogAnalysisKafkaInstancesRequest extends AbstractModel
{
    /**
     * @var string <p>CKafka 资源所属账号的 UIN。当前账号调用时必须与登录账号 UIN 一致。</p>
     */
    public $CkafkaUin;

    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @param string $CkafkaUin <p>CKafka 资源所属账号的 UIN。当前账号调用时必须与登录账号 UIN 一致。</p>
     * @param array $MemberId <p>集团账号的成员id</p>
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
        if (array_key_exists("CkafkaUin",$param) and $param["CkafkaUin"] !== null) {
            $this->CkafkaUin = $param["CkafkaUin"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }
    }
}
