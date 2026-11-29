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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 创建标签响应
 *
 * @method string getMessage() 获取响应消息
 * @method void setMessage(string $Message) 设置响应消息
 * @method array getTagIds() 获取创建成功的标签ID列表
 * @method void setTagIds(array $TagIds) 设置创建成功的标签ID列表
 * @method array getTags() 获取标签与标签值的关联关系列表
 * @method void setTags(array $Tags) 设置标签与标签值的关联关系列表
 * @method array getItems() 获取每个标签的创建结果（顺序与请求 Tags[] 一一对应）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setItems(array $Items) 设置每个标签的创建结果（顺序与请求 Tags[] 一一对应）
注意：此字段可能返回 null，表示取不到有效值。
 */
class CreateTagsRsp extends AbstractModel
{
    /**
     * @var string 响应消息
     */
    public $Message;

    /**
     * @var array 创建成功的标签ID列表
     */
    public $TagIds;

    /**
     * @var array 标签与标签值的关联关系列表
     */
    public $Tags;

    /**
     * @var array 每个标签的创建结果（顺序与请求 Tags[] 一一对应）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Items;

    /**
     * @param string $Message 响应消息
     * @param array $TagIds 创建成功的标签ID列表
     * @param array $Tags 标签与标签值的关联关系列表
     * @param array $Items 每个标签的创建结果（顺序与请求 Tags[] 一一对应）
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }

        if (array_key_exists("TagIds",$param) and $param["TagIds"] !== null) {
            $this->TagIds = $param["TagIds"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new TagIdRelation();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new CreateTagResultItem();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }
    }
}
