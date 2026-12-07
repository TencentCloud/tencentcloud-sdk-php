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
namespace TencentCloud\Clb\V20180317\Models;
use TencentCloud\Common\AbstractModel;

/**
 * RegenerateKeys请求参数结构体
 *
 * @method string getModelRouterId() 获取<p>模型路由实例ID</p>
 * @method void setModelRouterId(string $ModelRouterId) 设置<p>模型路由实例ID</p>
 * @method array getKeyIds() 获取<p>Key的ID列表</p>
 * @method void setKeyIds(array $KeyIds) 设置<p>Key的ID列表</p>
 * @method integer getOldKeyRetentionPeriod() 获取<p>旧Key到期时间</p><p>取值范围：[0, 720]</p><p>单位：小时</p>
 * @method void setOldKeyRetentionPeriod(integer $OldKeyRetentionPeriod) 设置<p>旧Key到期时间</p><p>取值范围：[0, 720]</p><p>单位：小时</p>
 */
class RegenerateKeysRequest extends AbstractModel
{
    /**
     * @var string <p>模型路由实例ID</p>
     */
    public $ModelRouterId;

    /**
     * @var array <p>Key的ID列表</p>
     */
    public $KeyIds;

    /**
     * @var integer <p>旧Key到期时间</p><p>取值范围：[0, 720]</p><p>单位：小时</p>
     */
    public $OldKeyRetentionPeriod;

    /**
     * @param string $ModelRouterId <p>模型路由实例ID</p>
     * @param array $KeyIds <p>Key的ID列表</p>
     * @param integer $OldKeyRetentionPeriod <p>旧Key到期时间</p><p>取值范围：[0, 720]</p><p>单位：小时</p>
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
        if (array_key_exists("ModelRouterId",$param) and $param["ModelRouterId"] !== null) {
            $this->ModelRouterId = $param["ModelRouterId"];
        }

        if (array_key_exists("KeyIds",$param) and $param["KeyIds"] !== null) {
            $this->KeyIds = $param["KeyIds"];
        }

        if (array_key_exists("OldKeyRetentionPeriod",$param) and $param["OldKeyRetentionPeriod"] !== null) {
            $this->OldKeyRetentionPeriod = $param["OldKeyRetentionPeriod"];
        }
    }
}
