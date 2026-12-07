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
namespace TencentCloud\Dts\V20211206\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeSyncCompareDiffItems返回参数结构体
 *
 * @method integer getTotalCount() 获取<p>查询结果的数量</p>
 * @method void setTotalCount(integer $TotalCount) 设置<p>查询结果的数量</p>
 * @method array getItems() 获取<p>查询结果详情</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setItems(array $Items) 设置<p>查询结果详情</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDownloadUrl() 获取<p>完整不一致详情下载URL，仅前端下载使用。</p>
 * @method void setDownloadUrl(string $DownloadUrl) 设置<p>完整不一致详情下载URL，仅前端下载使用。</p>
 * @method integer getFullCount() 获取<p>完整不一致行数</p>
 * @method void setFullCount(integer $FullCount) 设置<p>完整不一致行数</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeSyncCompareDiffItemsResponse extends AbstractModel
{
    /**
     * @var integer <p>查询结果的数量</p>
     */
    public $TotalCount;

    /**
     * @var array <p>查询结果详情</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Items;

    /**
     * @var string <p>完整不一致详情下载URL，仅前端下载使用。</p>
     */
    public $DownloadUrl;

    /**
     * @var integer <p>完整不一致行数</p>
     */
    public $FullCount;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $TotalCount <p>查询结果的数量</p>
     * @param array $Items <p>查询结果详情</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DownloadUrl <p>完整不一致详情下载URL，仅前端下载使用。</p>
     * @param integer $FullCount <p>完整不一致行数</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new DiffChunkItem();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }

        if (array_key_exists("DownloadUrl",$param) and $param["DownloadUrl"] !== null) {
            $this->DownloadUrl = $param["DownloadUrl"];
        }

        if (array_key_exists("FullCount",$param) and $param["FullCount"] !== null) {
            $this->FullCount = $param["FullCount"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
