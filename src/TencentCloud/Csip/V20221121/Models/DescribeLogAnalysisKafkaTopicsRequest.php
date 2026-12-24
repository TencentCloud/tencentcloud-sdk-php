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
 * DescribeLogAnalysisKafkaTopics请求参数结构体
 *
 * @method string getRegionId() 获取<p>CKafka 实例所在地域 ID，例如 ap-guangzhou。</p>
 * @method void setRegionId(string $RegionId) 设置<p>CKafka 实例所在地域 ID，例如 ap-guangzhou。</p>
 * @method string getInstance() 获取<p>待查询 Topic 的 CKafka 实例 ID，例如 ckafka-7ghz3q2m。</p>
 * @method void setInstance(string $Instance) 设置<p>待查询 Topic 的 CKafka 实例 ID，例如 ckafka-7ghz3q2m。</p>
 * @method string getCkafkaUin() 获取<p>CKafka 资源所属账号的 UIN。当前账号调用时必须与登录账号 UIN 一致。</p>
 * @method void setCkafkaUin(string $CkafkaUin) 设置<p>CKafka 资源所属账号的 UIN。当前账号调用时必须与登录账号 UIN 一致。</p>
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 */
class DescribeLogAnalysisKafkaTopicsRequest extends AbstractModel
{
    /**
     * @var string <p>CKafka 实例所在地域 ID，例如 ap-guangzhou。</p>
     */
    public $RegionId;

    /**
     * @var string <p>待查询 Topic 的 CKafka 实例 ID，例如 ckafka-7ghz3q2m。</p>
     */
    public $Instance;

    /**
     * @var string <p>CKafka 资源所属账号的 UIN。当前账号调用时必须与登录账号 UIN 一致。</p>
     */
    public $CkafkaUin;

    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @param string $RegionId <p>CKafka 实例所在地域 ID，例如 ap-guangzhou。</p>
     * @param string $Instance <p>待查询 Topic 的 CKafka 实例 ID，例如 ckafka-7ghz3q2m。</p>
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
        if (array_key_exists("RegionId",$param) and $param["RegionId"] !== null) {
            $this->RegionId = $param["RegionId"];
        }

        if (array_key_exists("Instance",$param) and $param["Instance"] !== null) {
            $this->Instance = $param["Instance"];
        }

        if (array_key_exists("CkafkaUin",$param) and $param["CkafkaUin"] !== null) {
            $this->CkafkaUin = $param["CkafkaUin"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }
    }
}
