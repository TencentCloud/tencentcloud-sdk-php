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
namespace TencentCloud\Workbuddyenterprise\V20260709\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Agent 的能力介绍，有序块数组；未配置时不返回该字段，客户端回退 Agent 的 Description
 *
 * @method array getBlocks() 获取<p>有序内容块，顺序即展示顺序；最多 8 块，图片块 ≤6，视频块 ≤1，序列化后不超过 32 KB</p>
 * @method void setBlocks(array $Blocks) 设置<p>有序内容块，顺序即展示顺序；最多 8 块，图片块 ≤6，视频块 ≤1，序列化后不超过 32 KB</p>
 */
class CapabilityIntro extends AbstractModel
{
    /**
     * @var array <p>有序内容块，顺序即展示顺序；最多 8 块，图片块 ≤6，视频块 ≤1，序列化后不超过 32 KB</p>
     */
    public $Blocks;

    /**
     * @param array $Blocks <p>有序内容块，顺序即展示顺序；最多 8 块，图片块 ≤6，视频块 ≤1，序列化后不超过 32 KB</p>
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
        if (array_key_exists("Blocks",$param) and $param["Blocks"] !== null) {
            $this->Blocks = [];
            foreach ($param["Blocks"] as $key => $value){
                $obj = new CapabilityBlock();
                $obj->deserialize($value);
                array_push($this->Blocks, $obj);
            }
        }
    }
}
