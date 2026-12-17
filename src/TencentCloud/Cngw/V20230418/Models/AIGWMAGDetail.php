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
 * 模型访问组详情
 *
 * @method AIGWMAGInfo getMagInfo() 获取<p>MAG 基础信息</p>
 * @method void setMagInfo(AIGWMAGInfo $MagInfo) 设置<p>MAG 基础信息</p>
 * @method array getReferencedByConsumerGroups() 获取<p>引用该 MAG 的消费者组 ID 列表</p>
 * @method void setReferencedByConsumerGroups(array $ReferencedByConsumerGroups) 设置<p>引用该 MAG 的消费者组 ID 列表</p>
 */
class AIGWMAGDetail extends AbstractModel
{
    /**
     * @var AIGWMAGInfo <p>MAG 基础信息</p>
     */
    public $MagInfo;

    /**
     * @var array <p>引用该 MAG 的消费者组 ID 列表</p>
     */
    public $ReferencedByConsumerGroups;

    /**
     * @param AIGWMAGInfo $MagInfo <p>MAG 基础信息</p>
     * @param array $ReferencedByConsumerGroups <p>引用该 MAG 的消费者组 ID 列表</p>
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
        if (array_key_exists("MagInfo",$param) and $param["MagInfo"] !== null) {
            $this->MagInfo = new AIGWMAGInfo();
            $this->MagInfo->deserialize($param["MagInfo"]);
        }

        if (array_key_exists("ReferencedByConsumerGroups",$param) and $param["ReferencedByConsumerGroups"] !== null) {
            $this->ReferencedByConsumerGroups = $param["ReferencedByConsumerGroups"];
        }
    }
}
