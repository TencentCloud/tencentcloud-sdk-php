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
namespace TencentCloud\Tdmq\V20200217\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateRocketMQTopicV2请求参数结构体
 *
 * @method string getTopic() 获取<p>主题名称</p>
 * @method void setTopic(string $Topic) 设置<p>主题名称</p>
 * @method string getType() 获取<p>主题类型，可选值为Normal, GlobalOrder, PartitionedOrder, Transaction, DelayScheduled。Transaction仅在专享版支持。</p>
 * @method void setType(string $Type) 设置<p>主题类型，可选值为Normal, GlobalOrder, PartitionedOrder, Transaction, DelayScheduled。Transaction仅在专享版支持。</p>
 * @method string getClusterId() 获取<p>集群ID</p>
 * @method void setClusterId(string $ClusterId) 设置<p>集群ID</p>
 * @method string getNamespace() 获取<p>主题所在的命名空间，4.x 通用集群命名空间固定为: tdmq_default</p>
 * @method void setNamespace(string $Namespace) 设置<p>主题所在的命名空间，4.x 通用集群命名空间固定为: tdmq_default</p>
 * @method string getRemark() 获取<p>备注</p>
 * @method void setRemark(string $Remark) 设置<p>备注</p>
 * @method integer getPartitionNum() 获取<p>分区数，全局顺序无效</p>
 * @method void setPartitionNum(integer $PartitionNum) 设置<p>分区数，全局顺序无效</p>
 * @method array getTagList() 获取<p>标签列表</p>
 * @method void setTagList(array $TagList) 设置<p>标签列表</p>
 */
class CreateRocketMQTopicV2Request extends AbstractModel
{
    /**
     * @var string <p>主题名称</p>
     */
    public $Topic;

    /**
     * @var string <p>主题类型，可选值为Normal, GlobalOrder, PartitionedOrder, Transaction, DelayScheduled。Transaction仅在专享版支持。</p>
     */
    public $Type;

    /**
     * @var string <p>集群ID</p>
     */
    public $ClusterId;

    /**
     * @var string <p>主题所在的命名空间，4.x 通用集群命名空间固定为: tdmq_default</p>
     */
    public $Namespace;

    /**
     * @var string <p>备注</p>
     */
    public $Remark;

    /**
     * @var integer <p>分区数，全局顺序无效</p>
     */
    public $PartitionNum;

    /**
     * @var array <p>标签列表</p>
     */
    public $TagList;

    /**
     * @param string $Topic <p>主题名称</p>
     * @param string $Type <p>主题类型，可选值为Normal, GlobalOrder, PartitionedOrder, Transaction, DelayScheduled。Transaction仅在专享版支持。</p>
     * @param string $ClusterId <p>集群ID</p>
     * @param string $Namespace <p>主题所在的命名空间，4.x 通用集群命名空间固定为: tdmq_default</p>
     * @param string $Remark <p>备注</p>
     * @param integer $PartitionNum <p>分区数，全局顺序无效</p>
     * @param array $TagList <p>标签列表</p>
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
        if (array_key_exists("Topic",$param) and $param["Topic"] !== null) {
            $this->Topic = $param["Topic"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("Namespace",$param) and $param["Namespace"] !== null) {
            $this->Namespace = $param["Namespace"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("PartitionNum",$param) and $param["PartitionNum"] !== null) {
            $this->PartitionNum = $param["PartitionNum"];
        }

        if (array_key_exists("TagList",$param) and $param["TagList"] !== null) {
            $this->TagList = [];
            foreach ($param["TagList"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->TagList, $obj);
            }
        }
    }
}
