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
namespace TencentCloud\Cfs\V20190719\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ScaleUpFileSystem请求参数结构体
 *
 * @method string getFileSystemId() 获取<p>文件系统ID，通过查询文件系统列表获取；<a href="https://cloud.tencent.com/document/product/582/38170">DescribeCfsFileSystems</a></p>
 * @method void setFileSystemId(string $FileSystemId) 设置<p>文件系统ID，通过查询文件系统列表获取；<a href="https://cloud.tencent.com/document/product/582/38170">DescribeCfsFileSystems</a></p>
 * @method integer getTargetCapacity() 获取<p>扩容的目标容量（单位GiB）</p>
 * @method void setTargetCapacity(integer $TargetCapacity) 设置<p>扩容的目标容量（单位GiB）</p>
 * @method integer getTargetCacheSize() 获取<p>缓存空间扩容的目标容量，单位 GiB。仅 StorageType=TVOL 时生效，其余类型传入将被忽略。步长 40960 GiB（40TiB）。不传表示仅扩容容量空间、缓存空间保持不变</p><p>单位：GiB</p>
 * @method void setTargetCacheSize(integer $TargetCacheSize) 设置<p>缓存空间扩容的目标容量，单位 GiB。仅 StorageType=TVOL 时生效，其余类型传入将被忽略。步长 40960 GiB（40TiB）。不传表示仅扩容容量空间、缓存空间保持不变</p><p>单位：GiB</p>
 */
class ScaleUpFileSystemRequest extends AbstractModel
{
    /**
     * @var string <p>文件系统ID，通过查询文件系统列表获取；<a href="https://cloud.tencent.com/document/product/582/38170">DescribeCfsFileSystems</a></p>
     */
    public $FileSystemId;

    /**
     * @var integer <p>扩容的目标容量（单位GiB）</p>
     */
    public $TargetCapacity;

    /**
     * @var integer <p>缓存空间扩容的目标容量，单位 GiB。仅 StorageType=TVOL 时生效，其余类型传入将被忽略。步长 40960 GiB（40TiB）。不传表示仅扩容容量空间、缓存空间保持不变</p><p>单位：GiB</p>
     */
    public $TargetCacheSize;

    /**
     * @param string $FileSystemId <p>文件系统ID，通过查询文件系统列表获取；<a href="https://cloud.tencent.com/document/product/582/38170">DescribeCfsFileSystems</a></p>
     * @param integer $TargetCapacity <p>扩容的目标容量（单位GiB）</p>
     * @param integer $TargetCacheSize <p>缓存空间扩容的目标容量，单位 GiB。仅 StorageType=TVOL 时生效，其余类型传入将被忽略。步长 40960 GiB（40TiB）。不传表示仅扩容容量空间、缓存空间保持不变</p><p>单位：GiB</p>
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
        if (array_key_exists("FileSystemId",$param) and $param["FileSystemId"] !== null) {
            $this->FileSystemId = $param["FileSystemId"];
        }

        if (array_key_exists("TargetCapacity",$param) and $param["TargetCapacity"] !== null) {
            $this->TargetCapacity = $param["TargetCapacity"];
        }

        if (array_key_exists("TargetCacheSize",$param) and $param["TargetCacheSize"] !== null) {
            $this->TargetCacheSize = $param["TargetCacheSize"];
        }
    }
}
