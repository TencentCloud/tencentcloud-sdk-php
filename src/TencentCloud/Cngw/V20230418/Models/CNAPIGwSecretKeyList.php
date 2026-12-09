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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 密钥列表
 *
 * @method array getSecretKeys() 获取<p>密钥列表</p>
 * @method void setSecretKeys(array $SecretKeys) 设置<p>密钥列表</p>
 * @method integer getTotalCount() 获取<p>总数</p>
 * @method void setTotalCount(integer $TotalCount) 设置<p>总数</p>
 * @method integer getExpiringSoonCount() 获取<p>当前可见且启用的、7 天内到期的消费者私有 API Key 数量；按基础筛选统计，不受分页及 ExpirationStatus 筛选影响。不适用时为 0。</p>
 * @method void setExpiringSoonCount(integer $ExpiringSoonCount) 设置<p>当前可见且启用的、7 天内到期的消费者私有 API Key 数量；按基础筛选统计，不受分页及 ExpirationStatus 筛选影响。不适用时为 0。</p>
 */
class CNAPIGwSecretKeyList extends AbstractModel
{
    /**
     * @var array <p>密钥列表</p>
     */
    public $SecretKeys;

    /**
     * @var integer <p>总数</p>
     */
    public $TotalCount;

    /**
     * @var integer <p>当前可见且启用的、7 天内到期的消费者私有 API Key 数量；按基础筛选统计，不受分页及 ExpirationStatus 筛选影响。不适用时为 0。</p>
     */
    public $ExpiringSoonCount;

    /**
     * @param array $SecretKeys <p>密钥列表</p>
     * @param integer $TotalCount <p>总数</p>
     * @param integer $ExpiringSoonCount <p>当前可见且启用的、7 天内到期的消费者私有 API Key 数量；按基础筛选统计，不受分页及 ExpirationStatus 筛选影响。不适用时为 0。</p>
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
        if (array_key_exists("SecretKeys",$param) and $param["SecretKeys"] !== null) {
            $this->SecretKeys = [];
            foreach ($param["SecretKeys"] as $key => $value){
                $obj = new CNAPIGwSecretKey();
                $obj->deserialize($value);
                array_push($this->SecretKeys, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("ExpiringSoonCount",$param) and $param["ExpiringSoonCount"] !== null) {
            $this->ExpiringSoonCount = $param["ExpiringSoonCount"];
        }
    }
}
